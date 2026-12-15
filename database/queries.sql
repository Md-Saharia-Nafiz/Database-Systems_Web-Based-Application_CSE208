-- BloodLink demo queries. Run AFTER database/bloodlink.sql
USE bloodlink;

-- ---------------------------------------------------------------------
-- 5. QUERIES FOR EVERY FEATURE (for demonstration)
-- ---------------------------------------------------------------------

-- Q1. All Donors page (sorted by name)
SELECT full_name, group_name, area_name, phone, donor_status
FROM v_donor_status ORDER BY full_name;

-- Q2. All Donors filter: blood group O+ in Mirpur 10
SELECT full_name, group_name, area_name, phone
FROM v_donor_status
WHERE group_name = 'O+' AND area_name = 'Mirpur 10';

-- Q3. Find Donors: available donors who can give blood to a B+ patient
SELECT v.full_name, v.group_name, v.area_name, v.phone
FROM v_donor_status v
JOIN blood_compatibility bc ON bc.donor_group_id = v.group_id
JOIN blood_group rg         ON rg.group_id = bc.recipient_group_id
WHERE rg.group_name = 'B+' AND v.donor_status = 'Available'
ORDER BY v.group_name, v.full_name;

-- Q4. Summary page: donors per blood group (total / available now / verified)
SELECT bg.group_name,
       COUNT(d.donor_id)                        AS total_donors,
       COALESCE(SUM(v.donor_status = 'Available'), 0) AS available_now,
       COALESCE(SUM(d.is_verified), 0)          AS verified
FROM blood_group bg
LEFT JOIN donor d          ON d.group_id = bg.group_id
LEFT JOIN v_donor_status v ON v.donor_id = d.donor_id
GROUP BY bg.group_id, bg.group_name
ORDER BY bg.group_id;

-- Q5. Request Record: requested vs received units per blood group
SELECT bg.group_name,
       COUNT(r.request_id)                                                 AS total_requests,
       COALESCE(SUM(r.units), 0)                                           AS units_requested,
       COALESCE(SUM(CASE WHEN r.status = 'Fulfilled' THEN r.units END), 0) AS units_received
FROM blood_group bg
LEFT JOIN blood_request r ON r.group_id = bg.group_id
GROUP BY bg.group_id, bg.group_name
ORDER BY bg.group_id;

-- Q6. Open requests with the number of matching available donors
SELECT r.request_id, r.patient_name, bg.group_name, r.units, r.hospital_name,
       r.urgency, r.needed_date,
       (SELECT COUNT(*)
          FROM v_donor_status v
          JOIN blood_compatibility bc ON bc.donor_group_id = v.group_id
         WHERE bc.recipient_group_id = r.group_id
           AND v.donor_status = 'Available') AS matching_donors
FROM blood_request r
JOIN blood_group bg ON bg.group_id = r.group_id
WHERE r.status = 'Open'
ORDER BY FIELD(r.urgency,'Urgent','Within 3 days','Within 7 days','Planned'), r.needed_date;

-- Q7. My Profile: open a donor by phone number, with donation history
SELECT d.full_name, bg.group_name, d.phone, d.last_donation_date, h.donation_date, h.place
FROM donor d
JOIN blood_group bg ON bg.group_id = d.group_id
LEFT JOIN donation_history h ON h.donor_id = d.donor_id
WHERE d.phone = '01000000007'
ORDER BY h.donation_date DESC;

-- Q8. Admin dashboard: totals
SELECT (SELECT COUNT(*) FROM donor)                                          AS donors,
       (SELECT COUNT(*) FROM donor WHERE is_verified = 1)                    AS verified,
       (SELECT COUNT(*) FROM v_donor_status WHERE donor_status = 'Available') AS available_now,
       (SELECT COUNT(*) FROM blood_request WHERE status = 'Open')            AS open_requests,
       (SELECT COUNT(*) FROM blood_request WHERE status = 'Fulfilled')       AS fulfilled;

-- Q9. Admin: supply vs demand by blood group (donors vs open requests)
SELECT bg.group_name,
       (SELECT COUNT(*) FROM donor d WHERE d.group_id = bg.group_id) AS donors,
       (SELECT COUNT(*) FROM blood_request r
         WHERE r.group_id = bg.group_id AND r.status = 'Open')       AS open_requests
FROM blood_group bg
ORDER BY bg.group_id;

-- Q10. Groups where open requests exceed available donors (shortage)
SELECT bg.group_name,
       COUNT(DISTINCT r.request_id) AS open_requests,
       COUNT(DISTINCT v.donor_id)   AS available_donors
FROM blood_group bg
JOIN blood_request r       ON r.group_id = bg.group_id AND r.status = 'Open'
LEFT JOIN v_donor_status v ON v.group_id = bg.group_id AND v.donor_status = 'Available'
GROUP BY bg.group_id, bg.group_name
HAVING open_requests > available_donors;

-- ---------------------------------------------------------------------
-- 6. DATA-CHANGING STATEMENTS (what the buttons do)
-- ---------------------------------------------------------------------

-- Become a Donor (register)
INSERT INTO donor (full_name, group_id, phone, area_id, last_donation_date)
VALUES ('Test Donor', (SELECT group_id FROM blood_group WHERE group_name = 'O+'), '01711111111',
        (SELECT area_id FROM area WHERE area_name = 'Dhanmondi'), NULL);

-- Blood Request (post)
INSERT INTO blood_request (patient_name, group_id, units, hospital_name, area_id, needed_date, phone, urgency)
VALUES ('Test Patient', (SELECT group_id FROM blood_group WHERE group_name = 'A+'), 2,
        'Square Hospitals', (SELECT area_id FROM area WHERE area_name = 'Farmgate'),
        CURDATE() + INTERVAL 2 DAY, '01822222222', 'Urgent');

-- Profile: add a donation (trigger updates last_donation_date)
INSERT INTO donation_history (donor_id, donation_date, place)
SELECT donor_id, CURDATE(), 'Dhaka Medical College Hospital' FROM donor WHERE phone = '01711111111';

-- Profile: toggle availability
UPDATE donor SET is_available = NOT is_available WHERE phone = '01711111111';

-- Profile: update information (changing group/phone un-verifies, via trigger)
UPDATE donor
SET full_name = 'Test Donor Updated',
    group_id  = (SELECT group_id FROM blood_group WHERE group_name = 'B+')
WHERE phone = '01711111111';

-- Admin: verify / unverify a donor, verify a request
UPDATE donor SET is_verified = NOT is_verified WHERE phone = '01711111111';
UPDATE blood_request SET is_verified = 1 WHERE patient_name = 'Test Patient';

-- Admin: change request status
UPDATE blood_request SET status = 'Fulfilled' WHERE patient_name = 'Test Patient';

-- Admin login check (returns 1 row when the PIN is correct)
SELECT admin_id FROM admin_user WHERE username = 'admin' AND pin_hash = SHA2('1234', 256);

-- Delete a request / a donor (donation history goes with it: ON DELETE CASCADE)
DELETE FROM blood_request WHERE patient_name = 'Test Patient';
DELETE FROM donor WHERE phone = '01711111111';
