/* =======================================================
   DATABASE: CUGC Music Archives Inventory System (MAISYS)
   ======================================================= */

     CREATE DATABASE IF NOT EXISTS db_maisys;
     USE db_maisys;

     -- 0. Users
     CREATE TABLE tbl_users (
          user_id INT AUTO_INCREMENT PRIMARY KEY,
          full_name VARCHAR(150) NOT NULL,
          password_hash VARCHAR(255) NOT NULL,
          change_passkey TINYINT(1) DEFAULT 1,
          position ENUM('Administrator', 'Moderator', 'Conductor', 'Member', 'Custodian') NOT NULL,
          status ENUM('Active', 'Inactive', 'Deleted') DEFAULT 'Active',
          copy_slot_no INT NULL,
          active_copy_slot_no INT GENERATED ALWAYS AS (
               CASE WHEN status = 'Active' AND position IN ('Member', 'Custodian')
                    THEN copy_slot_no ELSE NULL END
          ) PERSISTENT,
          deleted_at TIMESTAMP NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

          UNIQUE KEY uq_active_user_copy_slot_no (active_copy_slot_no)
     );

     -- 1. Sections
     CREATE TABLE tbl_sections (
          section_id INT AUTO_INCREMENT PRIMARY KEY,
          section_code CHAR(1) NOT NULL UNIQUE,
          section_name VARCHAR(50) NOT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
     );

     -- 2. Genres
     CREATE TABLE tbl_genres (
          genre_id INT AUTO_INCREMENT PRIMARY KEY,
          section_id INT NOT NULL,
          genre_no INT NOT NULL,
          genre_name VARCHAR(50) NOT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

          CONSTRAINT fk_section_genre
               FOREIGN KEY (section_id)
               REFERENCES tbl_sections(section_id)
               ON UPDATE CASCADE
               ON DELETE RESTRICT,

          CONSTRAINT uq_section_genre
               UNIQUE (section_id, genre_no)
     );

     -- 3. Boxes
     CREATE TABLE tbl_boxes (
          box_id INT AUTO_INCREMENT PRIMARY KEY,
          genre_id INT NOT NULL,
          box_no INT NOT NULL,
          box_description VARCHAR(100),
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

          CONSTRAINT fk_genre_box
               FOREIGN KEY (genre_id)
               REFERENCES tbl_genres(genre_id)
               ON UPDATE CASCADE
               ON DELETE RESTRICT,

          CONSTRAINT uq_genre_box
               UNIQUE (genre_id, box_no)
     );

     -- 4. Songs
     CREATE TABLE tbl_songs (
     song_id INT AUTO_INCREMENT PRIMARY KEY,
     box_id INT NOT NULL,
     song_no INT NOT NULL,
     title VARCHAR(100) NOT NULL,
     composer VARCHAR(100),
     arranger VARCHAR(100),
     lyricist VARCHAR(100),
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

     CONSTRAINT fk_box_song
          FOREIGN KEY (box_id)
          REFERENCES tbl_boxes(box_id)
          ON UPDATE CASCADE
          ON DELETE RESTRICT,

     CONSTRAINT uq_box_song
          UNIQUE (box_id, song_no)
     );

     -- 5. Copies
     CREATE TABLE tbl_copies (
          copy_id INT AUTO_INCREMENT PRIMARY KEY,
          song_id INT NOT NULL,
          copy_no INT NOT NULL,
          voice_part VARCHAR(80) NOT NULL DEFAULT 'Others',
          `condition` ENUM('Excellent', 'Good', 'Damaged') DEFAULT 'Good',
          status ENUM('Available', 'Dispensed', 'Reserved', 'Missing', 'Lost') DEFAULT 'Available',
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,  -- NEW

          CONSTRAINT fk_song_copy
               FOREIGN KEY (song_id)
               REFERENCES tbl_songs(song_id)
               ON UPDATE CASCADE
               ON DELETE RESTRICT,

          CONSTRAINT uq_song_copy
               UNIQUE (song_id, copy_no)
     );

     -- 5a. Configurable Copy Number Slots
     CREATE TABLE tbl_copy_slot_rules (
          rule_id INT AUTO_INCREMENT PRIMARY KEY,
          start_no INT NOT NULL,
          end_no INT NULL,
          role_name VARCHAR(80) NOT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          CONSTRAINT chk_copy_slot_range CHECK (start_no >= 1 AND (end_no IS NULL OR end_no >= start_no)),
          INDEX idx_copy_slot_start (start_no)
     );

     INSERT INTO tbl_copy_slot_rules (start_no, end_no, role_name) VALUES
          (1, 1, 'Conductor'),
          (2, 2, 'Assistant Conductor'),
          (3, 10, 'Soprano'),
          (11, 20, 'Alto'),
          (21, NULL, 'Others');

     -- 6. Dispensing
     CREATE TABLE tbl_dispensing (
          dispensing_id INT AUTO_INCREMENT PRIMARY KEY,
          recipient_name VARCHAR(150) NOT NULL,
          recipient_user_id INT NULL,
          purpose VARCHAR(150),
          dispense_date DATETIME DEFAULT CURRENT_TIMESTAMP,
          expected_return DATE,
          actual_return DATETIME DEFAULT NULL,
          status ENUM('Dispensed', 'Returned', 'Partially Returned', 'Overdue') DEFAULT 'Dispensed',
          issued_by INT NOT NULL,
          remarks TEXT,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

          CONSTRAINT fk_dispensing_user
               FOREIGN KEY (issued_by)
               REFERENCES tbl_users(user_id)
               ON UPDATE CASCADE
               ON DELETE RESTRICT,

          CONSTRAINT fk_dispensing_recipient_user
               FOREIGN KEY (recipient_user_id)
               REFERENCES tbl_users(user_id)
               ON UPDATE CASCADE
               ON DELETE SET NULL
     );

     -- 7. Dispensing Items
     CREATE TABLE tbl_dispensing_items (
          item_id INT AUTO_INCREMENT PRIMARY KEY,
          dispensing_id INT NOT NULL,
          copy_id INT NOT NULL,
          returned TINYINT(1) DEFAULT 0,
          returned_at TIMESTAMP NULL,
          remarks VARCHAR(100),
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

          CONSTRAINT fk_dispensing_item
               FOREIGN KEY (dispensing_id)
               REFERENCES tbl_dispensing(dispensing_id)
               ON UPDATE CASCADE
               ON DELETE CASCADE,

          CONSTRAINT fk_copy_dispensing
               FOREIGN KEY (copy_id)
               REFERENCES tbl_copies(copy_id)
               ON UPDATE CASCADE
               ON DELETE RESTRICT,

          CONSTRAINT uq_dispensed_copy
               UNIQUE (dispensing_id, copy_id)
     );

     -- 7a. Member Saved Scores
     CREATE TABLE IF NOT EXISTS tbl_member_favorites (
               favorite_id INT AUTO_INCREMENT PRIMARY KEY,
               user_id INT NOT NULL,
               song_id INT NOT NULL,
               created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
               CONSTRAINT fk_favorite_user
                    FOREIGN KEY (user_id)
                    REFERENCES tbl_users(user_id)
                    ON UPDATE CASCADE
                    ON DELETE CASCADE,
               CONSTRAINT fk_favorite_song
                    FOREIGN KEY (song_id)
                    REFERENCES tbl_songs(song_id)
                    ON UPDATE CASCADE
                    ON DELETE CASCADE,
               UNIQUE KEY uq_member_favorite_song (user_id, song_id)
     );

     -- 7b. Member Copy Requests (requests do not reserve inventory)
     CREATE TABLE IF NOT EXISTS tbl_copy_requests (
               request_id INT AUTO_INCREMENT PRIMARY KEY,
               user_id INT NOT NULL,
               song_id INT NOT NULL,
               request_note VARCHAR(255) NULL,
               status ENUM('Pending', 'Approved', 'Declined', 'Cancelled', 'Fulfilled') DEFAULT 'Pending',
               pending_song_id INT GENERATED ALWAYS AS (
                    CASE WHEN status = 'Pending' THEN song_id ELSE NULL END
               ) PERSISTENT,
               reviewed_by INT NULL,
               reviewed_at DATETIME NULL,
               created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
               updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
               CONSTRAINT fk_copy_request_user
                    FOREIGN KEY (user_id)
                    REFERENCES tbl_users(user_id)
                    ON UPDATE CASCADE
                    ON DELETE CASCADE,
               CONSTRAINT fk_copy_request_song
                    FOREIGN KEY (song_id)
                    REFERENCES tbl_songs(song_id)
                    ON UPDATE CASCADE
                    ON DELETE CASCADE,
               CONSTRAINT fk_copy_request_reviewer
                    FOREIGN KEY (reviewed_by)
                    REFERENCES tbl_users(user_id)
                    ON UPDATE CASCADE
                    ON DELETE SET NULL,
               UNIQUE KEY uq_pending_copy_request (user_id, pending_song_id),
               INDEX idx_copy_request_status (status, created_at)
     );

     -- 8. Audit Logs
     CREATE TABLE tbl_audit_logs (
          audit_id INT AUTO_INCREMENT PRIMARY KEY,
          table_name VARCHAR(50) NOT NULL,
          record_id INT NOT NULL,
          action ENUM('INSERT','UPDATE','DELETE','LOGIN','LOGOUT') NOT NULL,
          old_values JSON,
          new_values JSON,
          changed_by INT NULL,
          changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

          CONSTRAINT fk_audit_user
               FOREIGN KEY (changed_by)
               REFERENCES tbl_users(user_id)
               ON UPDATE CASCADE
               ON DELETE SET NULL,

          INDEX idx_audit_table_record (table_name, record_id),
          INDEX idx_audit_changed_at (changed_at)
     );

  /* ==============================
     INDEXES - Search & Performance
     ============================== */
     CREATE INDEX idx_songs_title ON tbl_songs(title);
     CREATE INDEX idx_songs_composer ON tbl_songs(composer);
     CREATE INDEX idx_copies_status ON tbl_copies(status);
     CREATE INDEX idx_copies_condition ON tbl_copies(`condition`);
     CREATE INDEX idx_dispensing_recipient ON tbl_dispensing(recipient_name);
     CREATE INDEX idx_dispensing_recipient_user ON tbl_dispensing(recipient_user_id);
     CREATE INDEX idx_dispensing_dates ON tbl_dispensing(dispense_date, expected_return);
     CREATE INDEX idx_dispensing_status ON tbl_dispensing(status);
     CREATE INDEX idx_dispensing_issued_by ON tbl_dispensing(issued_by);
     CREATE INDEX idx_dispensing_items_copy ON tbl_dispensing_items(copy_id);

  /* ====================================
     TRIGGERS - Business Rule Enforcement
     ==================================== */

     DELIMITER //

     -- T1: Validate dispensing issuer & dates on INSERT
     CREATE TRIGGER trg_before_insert_dispensing
     BEFORE INSERT ON tbl_dispensing
     FOR EACH ROW
     BEGIN
     DECLARE v_issuer_status ENUM('Active','Inactive','Deleted');

     SELECT status INTO v_issuer_status
     FROM tbl_users WHERE user_id = NEW.issued_by;

     IF v_issuer_status IS NULL OR v_issuer_status != 'Active' THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'Cannot create dispensing: issuer is not active or does not exist.';
     END IF;

     IF NEW.expected_return IS NOT NULL AND NEW.expected_return < DATE(NEW.dispense_date) THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'expected_return cannot be before dispense_date.';
     END IF;
     END //

     -- T2: Validate dispensing dates on UPDATE
     CREATE TRIGGER trg_before_update_dispensing
     BEFORE UPDATE ON tbl_dispensing
     FOR EACH ROW
     BEGIN
     IF NEW.expected_return IS NOT NULL AND NEW.expected_return < DATE(NEW.dispense_date) THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'expected_return cannot be before dispense_date.';
     END IF;
     END //

     -- T3: Prevent adding items to a closed dispensing
     CREATE TRIGGER trg_before_insert_dispensing_item_check_open
     BEFORE INSERT ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     DECLARE v_disp_status ENUM('Dispensed','Returned','Partially Returned','Overdue');

     SELECT status INTO v_disp_status
     FROM tbl_dispensing
     WHERE dispensing_id = NEW.dispensing_id;

     IF v_disp_status IS NULL THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'Cannot add item: dispensing does not exist.';
     ELSEIF v_disp_status = 'Returned' THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'Cannot add item: dispensing is already closed (Returned).';
     END IF;
     END //

     -- T4: Prevent dispensing unavailable/damaged copies
     CREATE TRIGGER trg_before_insert_dispensing_item
     BEFORE INSERT ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     DECLARE v_copy_status ENUM('Available','Dispensed','Reserved','Missing','Lost');
     DECLARE v_copy_condition ENUM('Excellent','Good','Damaged');

     SELECT status, `condition` INTO v_copy_status, v_copy_condition
     FROM tbl_copies WHERE copy_id = NEW.copy_id;

     IF v_copy_status IS NULL THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'Cannot dispense: copy does not exist.';
     ELSEIF v_copy_status != 'Available' THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'Cannot dispense: copy is not available.';
     END IF;

     IF v_copy_condition = 'Damaged' THEN
          SIGNAL SQLSTATE '45000'
          SET MESSAGE_TEXT = 'Cannot dispense: copy is damaged.';
     END IF;
     END //

     -- T5: Auto-set returned_at when returned flag flips to 1
     CREATE TRIGGER trg_before_update_dispensing_item_returned
     BEFORE UPDATE ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     IF NEW.returned = 1 AND OLD.returned = 0 THEN
          SET NEW.returned_at = NOW();
     ELSEIF NEW.returned = 0 AND OLD.returned = 1 THEN
          SET NEW.returned_at = NULL;
     END IF;
     END //

     -- T6: Auto-update copy status to Dispensed on checkout
     CREATE TRIGGER trg_after_insert_dispensing_item
     AFTER INSERT ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     UPDATE tbl_copies
     SET status = 'Dispensed'
     WHERE copy_id = NEW.copy_id
          AND status = 'Available';
     END //

     -- T7: Auto-update copy status to Available on return
     CREATE TRIGGER trg_after_update_dispensing_item_returned
     AFTER UPDATE ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     IF NEW.returned = 1 AND OLD.returned = 0 THEN
          UPDATE tbl_copies
          SET status = 'Available'
          WHERE copy_id = NEW.copy_id
               AND status = 'Dispensed';
     END IF;
     END //

     -- T8: Auto-close dispensing when all items returned
     CREATE TRIGGER trg_after_update_dispensing_item_check_complete
     AFTER UPDATE ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     DECLARE v_pending INT;
     DECLARE v_has_items INT;

     IF NEW.returned != OLD.returned OR NEW.dispensing_id != OLD.dispensing_id THEN
          SELECT COUNT(*) INTO v_has_items
          FROM tbl_dispensing_items
          WHERE dispensing_id = NEW.dispensing_id;

          SELECT COUNT(*) INTO v_pending
          FROM tbl_dispensing_items
          WHERE dispensing_id = NEW.dispensing_id AND returned = 0;

          IF v_has_items > 0 AND v_pending = 0 THEN
               UPDATE tbl_dispensing
               SET status = 'Returned',
                    actual_return = COALESCE(actual_return, NOW())
               WHERE dispensing_id = NEW.dispensing_id
               AND status != 'Returned';
          ELSEIF v_pending > 0 THEN
               UPDATE tbl_dispensing
               SET status = 'Partially Returned'
               WHERE dispensing_id = NEW.dispensing_id
               AND status NOT IN ('Returned', 'Partially Returned');
          END IF;

          IF OLD.dispensing_id IS NOT NULL AND NEW.dispensing_id != OLD.dispensing_id THEN
               SELECT COUNT(*) INTO v_has_items
               FROM tbl_dispensing_items
               WHERE dispensing_id = OLD.dispensing_id;

               SELECT COUNT(*) INTO v_pending
               FROM tbl_dispensing_items
               WHERE dispensing_id = OLD.dispensing_id AND returned = 0;

               IF v_has_items > 0 AND v_pending = 0 THEN
                    UPDATE tbl_dispensing
                    SET status = 'Returned',
                         actual_return = COALESCE(actual_return, NOW())
                    WHERE dispensing_id = OLD.dispensing_id
                    AND status != 'Returned';
               ELSEIF v_pending > 0 THEN
                    UPDATE tbl_dispensing
                    SET status = 'Partially Returned'
                    WHERE dispensing_id = OLD.dispensing_id
                    AND status NOT IN ('Returned', 'Partially Returned');
               END IF;
          END IF;
     END IF;
     END //

     -- T9: Auto-close dispensing when items are deleted
     CREATE TRIGGER trg_after_delete_dispensing_item_check_complete
     AFTER DELETE ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
     DECLARE v_pending INT;
     DECLARE v_has_items INT;
     DECLARE v_returned INT;

     SELECT COUNT(*) INTO v_has_items
     FROM tbl_dispensing_items
     WHERE dispensing_id = OLD.dispensing_id;

     SELECT COUNT(*) INTO v_pending
     FROM tbl_dispensing_items
     WHERE dispensing_id = OLD.dispensing_id AND returned = 0;

     SELECT COUNT(*) INTO v_returned
     FROM tbl_dispensing_items
     WHERE dispensing_id = OLD.dispensing_id AND returned = 1;

     IF v_has_items = 0 THEN
          UPDATE tbl_dispensing
          SET status = 'Returned',
               actual_return = COALESCE(actual_return, NOW())
          WHERE dispensing_id = OLD.dispensing_id;
     ELSEIF v_pending = 0 THEN
          UPDATE tbl_dispensing
          SET status = 'Returned',
               actual_return = COALESCE(actual_return, NOW())
          WHERE dispensing_id = OLD.dispensing_id
               AND status != 'Returned';
     ELSEIF v_returned > 0 THEN
          UPDATE tbl_dispensing
          SET status = 'Partially Returned'
          WHERE dispensing_id = OLD.dispensing_id
               AND status NOT IN ('Returned', 'Partially Returned');
     END IF;
     END //

     -- Audit all application data changes in the same transaction as the change.
     CREATE TRIGGER trg_audit_users_insert
     AFTER INSERT ON tbl_users
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_users', NEW.user_id, 'INSERT',
               JSON_OBJECT('full_name', NEW.full_name, 'change_passkey', NEW.change_passkey,
                    'position', NEW.position, 'copy_slot_no', NEW.copy_slot_no,
                    'status', NEW.status, 'deleted_at', NEW.deleted_at),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_users_update
     AFTER UPDATE ON tbl_users
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_users', NEW.user_id, 'UPDATE',
               JSON_OBJECT('full_name', OLD.full_name, 'change_passkey', OLD.change_passkey,
                    'position', OLD.position, 'copy_slot_no', OLD.copy_slot_no,
                    'status', OLD.status, 'deleted_at', OLD.deleted_at),
               JSON_OBJECT('full_name', NEW.full_name, 'change_passkey', NEW.change_passkey,
                    'position', NEW.position, 'copy_slot_no', NEW.copy_slot_no,
                    'status', NEW.status, 'deleted_at', NEW.deleted_at),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_users_delete
     AFTER DELETE ON tbl_users
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_users', OLD.user_id, 'DELETE',
               JSON_OBJECT('full_name', OLD.full_name, 'change_passkey', OLD.change_passkey,
                    'position', OLD.position, 'copy_slot_no', OLD.copy_slot_no,
                    'status', OLD.status, 'deleted_at', OLD.deleted_at),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_sections_insert
     AFTER INSERT ON tbl_sections
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_sections', NEW.section_id, 'INSERT',
               JSON_OBJECT('section_code', NEW.section_code, 'section_name', NEW.section_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_sections_update
     AFTER UPDATE ON tbl_sections
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_sections', NEW.section_id, 'UPDATE',
               JSON_OBJECT('section_code', OLD.section_code, 'section_name', OLD.section_name),
               JSON_OBJECT('section_code', NEW.section_code, 'section_name', NEW.section_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_sections_delete
     AFTER DELETE ON tbl_sections
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_sections', OLD.section_id, 'DELETE',
               JSON_OBJECT('section_code', OLD.section_code, 'section_name', OLD.section_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_genres_insert
     AFTER INSERT ON tbl_genres
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_genres', NEW.genre_id, 'INSERT',
               JSON_OBJECT('section_id', NEW.section_id, 'genre_no', NEW.genre_no, 'genre_name', NEW.genre_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_genres_update
     AFTER UPDATE ON tbl_genres
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_genres', NEW.genre_id, 'UPDATE',
               JSON_OBJECT('section_id', OLD.section_id, 'genre_no', OLD.genre_no, 'genre_name', OLD.genre_name),
               JSON_OBJECT('section_id', NEW.section_id, 'genre_no', NEW.genre_no, 'genre_name', NEW.genre_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_genres_delete
     AFTER DELETE ON tbl_genres
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_genres', OLD.genre_id, 'DELETE',
               JSON_OBJECT('section_id', OLD.section_id, 'genre_no', OLD.genre_no, 'genre_name', OLD.genre_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_boxes_insert
     AFTER INSERT ON tbl_boxes
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_boxes', NEW.box_id, 'INSERT',
               JSON_OBJECT('genre_id', NEW.genre_id, 'box_no', NEW.box_no, 'box_description', NEW.box_description),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_boxes_update
     AFTER UPDATE ON tbl_boxes
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_boxes', NEW.box_id, 'UPDATE',
               JSON_OBJECT('genre_id', OLD.genre_id, 'box_no', OLD.box_no, 'box_description', OLD.box_description),
               JSON_OBJECT('genre_id', NEW.genre_id, 'box_no', NEW.box_no, 'box_description', NEW.box_description),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_boxes_delete
     AFTER DELETE ON tbl_boxes
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_boxes', OLD.box_id, 'DELETE',
               JSON_OBJECT('genre_id', OLD.genre_id, 'box_no', OLD.box_no, 'box_description', OLD.box_description),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_songs_insert
     AFTER INSERT ON tbl_songs
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_songs', NEW.song_id, 'INSERT',
               JSON_OBJECT('box_id', NEW.box_id, 'song_no', NEW.song_no, 'title', NEW.title,
                    'composer', NEW.composer, 'arranger', NEW.arranger, 'lyricist', NEW.lyricist),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_songs_update
     AFTER UPDATE ON tbl_songs
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_songs', NEW.song_id, 'UPDATE',
               JSON_OBJECT('box_id', OLD.box_id, 'song_no', OLD.song_no, 'title', OLD.title,
                    'composer', OLD.composer, 'arranger', OLD.arranger, 'lyricist', OLD.lyricist),
               JSON_OBJECT('box_id', NEW.box_id, 'song_no', NEW.song_no, 'title', NEW.title,
                    'composer', NEW.composer, 'arranger', NEW.arranger, 'lyricist', NEW.lyricist),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_songs_delete
     AFTER DELETE ON tbl_songs
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_songs', OLD.song_id, 'DELETE',
               JSON_OBJECT('box_id', OLD.box_id, 'song_no', OLD.song_no, 'title', OLD.title,
                    'composer', OLD.composer, 'arranger', OLD.arranger, 'lyricist', OLD.lyricist),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_copies_insert
     AFTER INSERT ON tbl_copies
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_copies', NEW.copy_id, 'INSERT',
               JSON_OBJECT('song_id', NEW.song_id, 'copy_no', NEW.copy_no, 'voice_part', NEW.voice_part,
                    'condition', NEW.`condition`, 'status', NEW.status),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_copies_update
     AFTER UPDATE ON tbl_copies
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_copies', NEW.copy_id, 'UPDATE',
               JSON_OBJECT('song_id', OLD.song_id, 'copy_no', OLD.copy_no, 'voice_part', OLD.voice_part,
                    'condition', OLD.`condition`, 'status', OLD.status),
               JSON_OBJECT('song_id', NEW.song_id, 'copy_no', NEW.copy_no, 'voice_part', NEW.voice_part,
                    'condition', NEW.`condition`, 'status', NEW.status),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_copies_delete
     AFTER DELETE ON tbl_copies
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_copies', OLD.copy_id, 'DELETE',
               JSON_OBJECT('song_id', OLD.song_id, 'copy_no', OLD.copy_no, 'voice_part', OLD.voice_part,
                    'condition', OLD.`condition`, 'status', OLD.status),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_copy_slot_rules_insert
     AFTER INSERT ON tbl_copy_slot_rules
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_copy_slot_rules', NEW.rule_id, 'INSERT',
               JSON_OBJECT('start_no', NEW.start_no, 'end_no', NEW.end_no, 'role_name', NEW.role_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_copy_slot_rules_update
     AFTER UPDATE ON tbl_copy_slot_rules
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_copy_slot_rules', NEW.rule_id, 'UPDATE',
               JSON_OBJECT('start_no', OLD.start_no, 'end_no', OLD.end_no, 'role_name', OLD.role_name),
               JSON_OBJECT('start_no', NEW.start_no, 'end_no', NEW.end_no, 'role_name', NEW.role_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_copy_slot_rules_delete
     AFTER DELETE ON tbl_copy_slot_rules
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_copy_slot_rules', OLD.rule_id, 'DELETE',
               JSON_OBJECT('start_no', OLD.start_no, 'end_no', OLD.end_no, 'role_name', OLD.role_name),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_dispensing_insert
     AFTER INSERT ON tbl_dispensing
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_dispensing', NEW.dispensing_id, 'INSERT',
               JSON_OBJECT('recipient_name', NEW.recipient_name, 'recipient_user_id', NEW.recipient_user_id,
                    'purpose', NEW.purpose, 'dispense_date', NEW.dispense_date,
                    'expected_return', NEW.expected_return, 'actual_return', NEW.actual_return,
                    'status', NEW.status, 'issued_by', NEW.issued_by, 'remarks', NEW.remarks),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_dispensing_update
     AFTER UPDATE ON tbl_dispensing
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_dispensing', NEW.dispensing_id, 'UPDATE',
               JSON_OBJECT('recipient_name', OLD.recipient_name, 'recipient_user_id', OLD.recipient_user_id,
                    'purpose', OLD.purpose, 'dispense_date', OLD.dispense_date,
                    'expected_return', OLD.expected_return, 'actual_return', OLD.actual_return,
                    'status', OLD.status, 'issued_by', OLD.issued_by, 'remarks', OLD.remarks),
               JSON_OBJECT('recipient_name', NEW.recipient_name, 'recipient_user_id', NEW.recipient_user_id,
                    'purpose', NEW.purpose, 'dispense_date', NEW.dispense_date,
                    'expected_return', NEW.expected_return, 'actual_return', NEW.actual_return,
                    'status', NEW.status, 'issued_by', NEW.issued_by, 'remarks', NEW.remarks),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_dispensing_delete
     AFTER DELETE ON tbl_dispensing
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_dispensing', OLD.dispensing_id, 'DELETE',
               JSON_OBJECT('recipient_name', OLD.recipient_name, 'recipient_user_id', OLD.recipient_user_id,
                    'purpose', OLD.purpose, 'dispense_date', OLD.dispense_date,
                    'expected_return', OLD.expected_return, 'actual_return', OLD.actual_return,
                    'status', OLD.status, 'issued_by', OLD.issued_by, 'remarks', OLD.remarks),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_dispensing_items_insert
     AFTER INSERT ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, new_values, changed_by)
          VALUES ('tbl_dispensing_items', NEW.item_id, 'INSERT',
               JSON_OBJECT('dispensing_id', NEW.dispensing_id, 'copy_id', NEW.copy_id,
                    'returned', NEW.returned, 'returned_at', NEW.returned_at, 'remarks', NEW.remarks),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_dispensing_items_update
     AFTER UPDATE ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, new_values, changed_by)
          VALUES ('tbl_dispensing_items', NEW.item_id, 'UPDATE',
               JSON_OBJECT('dispensing_id', OLD.dispensing_id, 'copy_id', OLD.copy_id,
                    'returned', OLD.returned, 'returned_at', OLD.returned_at, 'remarks', OLD.remarks),
               JSON_OBJECT('dispensing_id', NEW.dispensing_id, 'copy_id', NEW.copy_id,
                    'returned', NEW.returned, 'returned_at', NEW.returned_at, 'remarks', NEW.remarks),
               @mai_audit_user_id);
     END //

     CREATE TRIGGER trg_audit_dispensing_items_delete
     AFTER DELETE ON tbl_dispensing_items
     FOR EACH ROW
     BEGIN
          INSERT INTO tbl_audit_logs (table_name, record_id, action, old_values, changed_by)
          VALUES ('tbl_dispensing_items', OLD.item_id, 'DELETE',
               JSON_OBJECT('dispensing_id', OLD.dispensing_id, 'copy_id', OLD.copy_id,
                    'returned', OLD.returned, 'returned_at', OLD.returned_at, 'remarks', OLD.remarks),
               @mai_audit_user_id);
     END //

     DELIMITER ;

  /* ====================================
     VIEWS - Reporting & Flattened Access
     ==================================== */

     -- V1: Complete Song Catalog
     CREATE VIEW vw_song_catalog AS
     SELECT
     s.section_code,
     s.section_name,
     g.genre_no,
     g.genre_name,
     b.box_no,
     b.box_description,
     sg.song_no,
     sg.title,
     sg.composer,
     sg.arranger,
     sg.lyricist,
     COUNT(c.copy_id) AS total_copies,
     SUM(CASE WHEN c.status = 'Available' THEN 1 ELSE 0 END) AS available_copies
     FROM tbl_sections s
     JOIN tbl_genres g ON g.section_id = s.section_id
     JOIN tbl_boxes b ON b.genre_id = g.genre_id
     JOIN tbl_songs sg ON sg.box_id = b.box_id
     LEFT JOIN tbl_copies c ON c.song_id = sg.song_id
     GROUP BY
     sg.song_id, s.section_code, s.section_name,
     g.genre_no, g.genre_name, b.box_no, b.box_description,
     sg.song_no, sg.title, sg.composer, sg.arranger, sg.lyricist
     ORDER BY s.section_code, g.genre_no, b.box_no, sg.song_no;

     -- V2: Active Dispensing
     CREATE VIEW vw_active_dispensing AS
     SELECT
     d.dispensing_id,
     d.recipient_name,
     d.recipient_user_id,
     d.purpose,
     d.dispense_date,
     d.expected_return,
     d.status AS dispensing_status,
     u.full_name AS issued_by_name,
     COUNT(di.item_id) AS total_items,
     SUM(di.returned) AS returned_items,
     GROUP_CONCAT(
          CONCAT(sg.title, ' [Copy #', c.copy_no, ', ', c.voice_part, ']')
          SEPARATOR ' | '
     ) AS items_list
     FROM tbl_dispensing d
     JOIN tbl_users u ON u.user_id = d.issued_by
     JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
     JOIN tbl_copies c ON c.copy_id = di.copy_id
     JOIN tbl_songs sg ON sg.song_id = c.song_id
     WHERE d.status IN ('Dispensed', 'Partially Returned', 'Overdue')
     GROUP BY
     d.dispensing_id, d.recipient_name, d.recipient_user_id,
     d.purpose, d.dispense_date, d.expected_return,
     d.status, u.full_name;

     -- V3: Overdue Dispensing Only
     CREATE VIEW vw_overdue_dispensing AS
     SELECT *
     FROM vw_active_dispensing
     WHERE expected_return < CURDATE()
     AND dispensing_status != 'Returned';

     -- V4: Copy Inventory
     CREATE VIEW vw_copy_inventory AS
     SELECT
     c.copy_id,
     c.copy_no,
     c.voice_part,
     c.condition,
     c.status AS copy_status,
     c.created_at AS copy_acquired,
     sg.title,
     sg.composer,
     b.box_no,
     b.box_description,
     g.genre_name,
     s.section_code
     FROM tbl_copies c
     JOIN tbl_songs sg ON sg.song_id = c.song_id
     JOIN tbl_boxes b ON b.box_id = sg.box_id
     JOIN tbl_genres g ON g.genre_id = b.genre_id
     JOIN tbl_sections s ON s.section_id = g.section_id;

     -- V5: Borrower History
     CREATE VIEW vw_borrower_history AS
     SELECT
     d.recipient_name,
     d.dispensing_id,
     d.dispense_date,
     d.expected_return,
     d.actual_return,
     d.status AS dispensing_status,
     sg.title,
     c.copy_no,
     c.voice_part,
     di.returned AS item_returned,
     di.returned_at,
     di.remarks AS item_remarks
     FROM tbl_dispensing d
     JOIN tbl_dispensing_items di ON di.dispensing_id = d.dispensing_id
     JOIN tbl_copies c ON c.copy_id = di.copy_id
     JOIN tbl_songs sg ON sg.song_id = c.song_id
     ORDER BY d.recipient_name, d.dispense_date DESC;

     -- V6: Audit Trail
     CREATE VIEW vw_recent_audit AS
     SELECT
     a.audit_id,
     a.table_name,
     a.record_id,
     a.action,
     a.old_values,
     a.new_values,
     u.full_name AS changed_by_name,
     a.changed_at
     FROM tbl_audit_logs a
     LEFT JOIN tbl_users u ON u.user_id = a.changed_by
     WHERE a.changed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
     ORDER BY a.changed_at DESC;