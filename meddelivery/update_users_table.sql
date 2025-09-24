-- Add missing columns to users table
ALTER TABLE users
ADD COLUMN full_name VARCHAR(100) AFTER email,
ADD COLUMN address TEXT AFTER full_name,
ADD COLUMN phone VARCHAR(20) AFTER address; 