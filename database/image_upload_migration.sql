USE football_club;

ALTER TABLE players
    ADD COLUMN profile_picture VARCHAR(255) NULL;

ALTER TABLE matches
    ADD COLUMN opponent_logo VARCHAR(255) NULL;
