USE db_maisys;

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
