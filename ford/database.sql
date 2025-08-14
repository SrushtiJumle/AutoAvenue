-- Drop existing tables
DROP TABLE IF EXISTS cardinfo;



-- Create cardinfo table
CREATE TABLE cardinfo (
    card_number VARCHAR(16) PRIMARY KEY,
    cvvno VARCHAR(3),
    exp_date VARCHAR(10)
);

-- Insert data into cardinfo table
INSERT INTO cardinfo VALUES ('1234567890123456', '123', '12/25');
INSERT INTO cardinfo VALUES ('9876543210987654', '456', '09/24');
INSERT INTO cardinfo VALUES ('5678901234567890', '789', '03/27');



-- Display data from cardinfo table
SELECT * FROM cardinfo;
