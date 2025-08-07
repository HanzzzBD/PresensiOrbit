-- Update status column to use new enum values
ALTER TABLE presensi MODIFY COLUMN status ENUM('hadir', 'tidak_hadir') DEFAULT 'hadir';

-- Update existing data from 'alfa' to 'tidak_hadir'
UPDATE presensi SET status = 'tidak_hadir' WHERE status = 'alfa'; 