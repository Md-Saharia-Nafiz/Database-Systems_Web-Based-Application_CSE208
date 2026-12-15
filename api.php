<?php
// BloodLink API: the browser (app.js) talks to MySQL only through this file.
//   GET  api.php?action=load         -> all donors + requests as JSON
//   POST api.php?action=sync         -> saves the changes into MySQL tables
//   POST api.php?action=admin_login  -> checks the admin PIN against the hash in MySQL
ini_set('display_errors', '0');
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function fail(int $code, string $msg)
{
    http_response_code($code);
    echo json_encode(['error' => $msg]);
    exit;
}

function cut(string $s, int $n): string
{
    return function_exists('mb_substr') ? mb_substr($s, 0, $n) : substr($s, 0, $n);
}

function valid_date($s): bool
{
    return is_string($s)
        && preg_match('/^\d{4}-\d{2}-\d{2}$/', $s) === 1
        && checkdate((int) substr($s, 5, 2), (int) substr($s, 8, 2), (int) substr($s, 0, 4));
}

function clean_phone($p): string
{
    return preg_replace('/[\s-]+/', '', trim((string) $p));
}

function read_json(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

// ---------------------------------------------------------------- load
function action_load(): void
{
    $pdo = db();
    $out = ['donors' => [], 'reqs' => []];

    $hist = [];
    foreach ($pdo->query('SELECT donor_id, donation_date, place FROM donation_history ORDER BY history_id') as $h) {
        $hist[(int) $h['donor_id']][] = ['date' => $h['donation_date'], 'place' => $h['place']];
    }

    $sql = "SELECT d.donor_id, d.full_name, g.group_name, d.phone, COALESCE(a.area_name, '') AS area_name,
                   d.is_available, d.last_donation_date, d.is_verified, d.created_at
            FROM donor d
            JOIN blood_group g ON g.group_id = d.group_id
            LEFT JOIN area a ON a.area_id = d.area_id
            ORDER BY d.donor_id";
    foreach ($pdo->query($sql) as $d) {
        $id = (int) $d['donor_id'];
        $out['donors'][] = [
            'id'       => (string) $id,
            'name'     => $d['full_name'],
            'group'    => $d['group_name'],
            'phone'    => $d['phone'],
            'loc'      => $d['area_name'],
            'avail'    => (int) $d['is_available'],
            'last'     => $d['last_donation_date'] ?? '',
            'verified' => (int) $d['is_verified'],
            'hist'     => $hist[$id] ?? [],
            'created'  => $d['created_at'],
        ];
    }

    // Newest requests first; the first 20 rows are the demo data (kept in their original order).
    $sql = "SELECT r.request_id, r.patient_name, g.group_name, r.units, r.hospital_name,
                   COALESCE(a.area_name, '') AS area_name, r.needed_date, r.phone, r.urgency,
                   r.status, r.is_verified, r.created_at
            FROM blood_request r
            JOIN blood_group g ON g.group_id = r.group_id
            LEFT JOIN area a ON a.area_id = r.area_id
            ORDER BY (r.request_id > 20) DESC,
                     IF(r.request_id > 20, 0 - CAST(r.request_id AS SIGNED), CAST(r.request_id AS SIGNED))";
    foreach ($pdo->query($sql) as $r) {
        $out['reqs'][] = [
            'id'       => (string) (int) $r['request_id'],
            'patient'  => $r['patient_name'],
            'group'    => $r['group_name'],
            'units'    => (int) $r['units'],
            'hospital' => $r['hospital_name'],
            'loc'      => $r['area_name'],
            'date'     => $r['needed_date'],
            'phone'    => $r['phone'],
            'urgency'  => $r['urgency'],
            'status'   => $r['status'],
            'verified' => (int) $r['is_verified'],
            'created'  => $r['created_at'],
        ];
    }

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
}

// ---------------------------------------------------------------- sync
// The page sends its full list of donors and requests. This function compares it with
// the MySQL tables and runs the needed INSERT / UPDATE / DELETE inside one transaction.
function action_sync(): void
{
    $in = read_json();
    if (!isset($in['donors'], $in['reqs']) || !is_array($in['donors']) || !is_array($in['reqs'])) {
        fail(400, 'Invalid data sent to the server.');
    }

    $pdo    = db();
    $groups = array_map('intval', $pdo->query('SELECT group_name, group_id FROM blood_group')->fetchAll(PDO::FETCH_KEY_PAIR));
    $areas  = array_map('intval', $pdo->query('SELECT area_name, area_id FROM area')->fetchAll(PDO::FETCH_KEY_PAIR));
    $map    = ['donors' => [], 'reqs' => []];

    $pdo->beginTransaction();
    try {
        // ---------- donors ----------
        $cur = [];
        foreach ($pdo->query('SELECT donor_id, full_name, group_id, phone, area_id, is_available, last_donation_date, is_verified FROM donor') as $r) {
            $cur[(int) $r['donor_id']] = $r;
        }
        $curHist = [];
        foreach ($pdo->query('SELECT donor_id, donation_date, place FROM donation_history ORDER BY history_id') as $h) {
            $curHist[(int) $h['donor_id']][] = $h['donation_date'] . '|' . $h['place'];
        }

        // delete donors that are no longer in the page (history goes too: ON DELETE CASCADE)
        $present = [];
        foreach ($in['donors'] as $d) {
            $cid = (string) ($d['id'] ?? '');
            if (ctype_digit($cid)) {
                $present[(int) $cid] = true;
            }
        }
        $del = $pdo->prepare('DELETE FROM donor WHERE donor_id = ?');
        foreach (array_keys($cur) as $id) {
            if (!isset($present[$id])) {
                $del->execute([$id]);
            }
        }

        $insD = $pdo->prepare('INSERT INTO donor (full_name, group_id, phone, area_id, is_available, last_donation_date, is_verified, created_at) VALUES (?,?,?,?,?,?,?,?)');
        $updD = $pdo->prepare('UPDATE donor SET full_name=?, group_id=?, phone=?, area_id=?, is_available=?, last_donation_date=?, is_verified=? WHERE donor_id=?');
        $delH = $pdo->prepare('DELETE FROM donation_history WHERE donor_id = ?');
        $insH = $pdo->prepare('INSERT INTO donation_history (donor_id, donation_date, place) VALUES (?,?,?)');

        foreach ($in['donors'] as $d) {
            $name  = cut(trim((string) ($d['name'] ?? '')), 60);
            $gid   = $groups[(string) ($d['group'] ?? '')] ?? null;
            $phone = clean_phone($d['phone'] ?? '');
            if ($name === '' || $gid === null || preg_match('/^\+?\d{8,15}$/', $phone) !== 1) {
                throw new RuntimeException('Invalid donor data (name, blood group or phone number).');
            }
            $loc   = (string) ($d['loc'] ?? '');
            $aid   = ($loc !== '' && isset($areas[$loc])) ? $areas[$loc] : null;
            $avail = empty($d['avail']) ? 0 : 1;
            $ver   = empty($d['verified']) ? 0 : 1;
            $last  = valid_date($d['last'] ?? '') ? $d['last'] : null;
            $made  = valid_date($d['created'] ?? '') ? $d['created'] : date('Y-m-d');

            $hist = [];
            foreach ((array) ($d['hist'] ?? []) as $h) {
                if (is_array($h) && valid_date($h['date'] ?? '')) {
                    $hist[] = [$h['date'], cut(trim((string) ($h['place'] ?? '')), 100)];
                }
            }

            $cid = (string) ($d['id'] ?? '');
            $id  = (ctype_digit($cid) && isset($cur[(int) $cid])) ? (int) $cid : 0;

            if ($id > 0) {
                $row = $cur[$id];
                $oldArea = $row['area_id'] === null ? null : (int) $row['area_id'];
                if ($row['full_name'] !== $name || (int) $row['group_id'] !== $gid || $row['phone'] !== $phone
                    || $oldArea !== $aid || (int) $row['is_available'] !== $avail
                    || $row['last_donation_date'] !== $last || (int) $row['is_verified'] !== $ver) {
                    $updD->execute([$name, $gid, $phone, $aid, $avail, $last, $ver, $id]);
                }
            } else {
                $insD->execute([$name, $gid, $phone, $aid, $avail, $last, $ver, $made]);
                $id = (int) $pdo->lastInsertId();
                $map['donors'][$cid] = (string) $id;
            }

            $now = [];
            foreach ($hist as $h) {
                $now[] = $h[0] . '|' . $h[1];
            }
            if (($curHist[$id] ?? []) !== $now) {
                $delH->execute([$id]);
                foreach ($hist as $h) {
                    $insH->execute([$id, $h[0], $h[1]]);
                }
            }
        }

        // ---------- blood requests ----------
        $urgencies = ['Urgent', 'Within 3 days', 'Within 7 days', 'Planned'];
        $statuses  = ['Open', 'Fulfilled', 'Closed'];

        $curR = [];
        foreach ($pdo->query('SELECT request_id, patient_name, group_id, units, hospital_name, area_id, needed_date, phone, urgency, status, is_verified FROM blood_request') as $r) {
            $curR[(int) $r['request_id']] = $r;
        }

        $presentR = [];
        foreach ($in['reqs'] as $q) {
            $cid = (string) ($q['id'] ?? '');
            if (ctype_digit($cid)) {
                $presentR[(int) $cid] = true;
            }
        }
        $delR = $pdo->prepare('DELETE FROM blood_request WHERE request_id = ?');
        foreach (array_keys($curR) as $id) {
            if (!isset($presentR[$id])) {
                $delR->execute([$id]);
            }
        }

        $insR = $pdo->prepare('INSERT INTO blood_request (patient_name, group_id, units, hospital_name, area_id, needed_date, phone, urgency, status, is_verified, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        $updR = $pdo->prepare('UPDATE blood_request SET patient_name=?, group_id=?, units=?, hospital_name=?, area_id=?, needed_date=?, phone=?, urgency=?, status=?, is_verified=? WHERE request_id=?');

        foreach ($in['reqs'] as $q) {
            $patient  = cut(trim((string) ($q['patient'] ?? '')), 80);
            $hospital = cut(trim((string) ($q['hospital'] ?? '')), 100);
            $gid      = $groups[(string) ($q['group'] ?? '')] ?? null;
            $phone    = clean_phone($q['phone'] ?? '');
            $urgency  = (string) ($q['urgency'] ?? '');
            $status   = (string) ($q['status'] ?? '');
            if ($patient === '' || $hospital === '' || $gid === null || !valid_date($q['date'] ?? '')
                || preg_match('/^\+?\d{8,15}$/', $phone) !== 1
                || !in_array($urgency, $urgencies, true) || !in_array($status, $statuses, true)) {
                throw new RuntimeException('Invalid blood request data.');
            }
            $units = max(1, min(20, (int) ($q['units'] ?? 1)));
            $loc   = (string) ($q['loc'] ?? '');
            $aid   = ($loc !== '' && isset($areas[$loc])) ? $areas[$loc] : null;
            $ver   = empty($q['verified']) ? 0 : 1;
            $made  = valid_date($q['created'] ?? '') ? $q['created'] : date('Y-m-d');

            $cid = (string) ($q['id'] ?? '');
            $id  = (ctype_digit($cid) && isset($curR[(int) $cid])) ? (int) $cid : 0;

            if ($id > 0) {
                $row = $curR[$id];
                $oldArea = $row['area_id'] === null ? null : (int) $row['area_id'];
                if ($row['patient_name'] !== $patient || (int) $row['group_id'] !== $gid || (int) $row['units'] !== $units
                    || $row['hospital_name'] !== $hospital || $oldArea !== $aid || $row['needed_date'] !== $q['date']
                    || $row['phone'] !== $phone || $row['urgency'] !== $urgency || $row['status'] !== $status
                    || (int) $row['is_verified'] !== $ver) {
                    $updR->execute([$patient, $gid, $units, $hospital, $aid, $q['date'], $phone, $urgency, $status, $ver, $id]);
                }
            } else {
                $insR->execute([$patient, $gid, $units, $hospital, $aid, $q['date'], $phone, $urgency, $status, $ver, $made]);
                $map['reqs'][$cid] = (string) $pdo->lastInsertId();
            }
        }

        $pdo->commit();
    } catch (RuntimeException $e) {
        $pdo->rollBack();
        fail(422, $e->getMessage());
    } catch (PDOException $e) {
        $pdo->rollBack();
        if (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062) {
            fail(409, 'This phone number is already registered.');
        }
        fail(500, 'Database error while saving. Please try again.');
    }

    echo json_encode(['ok' => true, 'map' => $map]);
}

// ---------------------------------------------------------------- admin login
function action_admin_login(): void
{
    $in  = read_json();
    $pin = (string) ($in['pin'] ?? '');
    $st  = db()->prepare("SELECT admin_id FROM admin_user WHERE username = 'admin' AND pin_hash = SHA2(?, 256)");
    $st->execute([$pin]);
    echo json_encode(['ok' => $st->fetch() !== false]);
}

// ---------------------------------------------------------------- router
try {
    $action = $_GET['action'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($action === 'load' && $method === 'GET') {
        action_load();
    } elseif ($action === 'sync' && $method === 'POST') {
        action_sync();
    } elseif ($action === 'admin_login' && $method === 'POST') {
        action_admin_login();
    } else {
        fail(404, 'Unknown action.');
    }
} catch (PDOException $e) {
    fail(500, 'Cannot connect to the MySQL database. Start MySQL, import database/bloodlink.sql and check config.php.');
}
