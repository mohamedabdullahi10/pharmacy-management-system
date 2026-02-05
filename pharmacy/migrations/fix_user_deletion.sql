-- Drop existing foreign key (Use the constraint name from error message if known, usually sales_ibfk_1)
ALTER TABLE sales DROP FOREIGN KEY sales_ibfk_1;

-- Modify user_id to allow NULL (Important step!)
ALTER TABLE sales MODIFY COLUMN user_id INT(11) NULL;

-- Add new foreign key with SET NULL
ALTER TABLE sales ADD CONSTRAINT sales_user_fk 
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;
