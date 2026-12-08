USE football_club;

INSERT INTO players (full_name, position, jersey_no, dob) VALUES
('Alex Morgan', 'Forward', 9, '2001-04-12'),
('Jordan Smith', 'Goalkeeper', 1, '1999-08-21'),
('Samuel Kamanzi', 'Midfielder', 8, '2000-02-15');

INSERT INTO matches (opponent, match_date, venue, result) VALUES
('City United', '2026-12-01', 'Club Stadium', 'Pending'),
('Riverside FC', '2026-10-20', 'Riverside Ground', '2-1');

INSERT INTO trainings (training_date, focus_area, attendance_count) VALUES
('2026-11-10', 'Passing and ball control', 18),
('2026-11-12', 'Fitness and endurance', 20);
