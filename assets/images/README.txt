IMAGE ASSETS GUIDE
==================

Player profile pictures:
- Upload from the Add/Edit Player form on players.php.
- Uploaded files are saved automatically in assets/images/players/.
- default.svg is shown when a player has no uploaded picture.

Opponent team logos:
- Upload from the Add/Edit Match form on matches.php.
- Uploaded files are saved automatically in assets/images/teams/.
- default-team.svg is shown when a match has no uploaded logo.

Dashboard background:
- The dashboard background is assets/images/dashboard/dashboard-background.svg.
- Replace this file with your own stadium/club background image if desired.
- If you use JPG or PNG instead, update the image filename in assets/css/style.css.
- Keep the image wide (recommended 1600 x 700 pixels).

Upload rules:
- JPG, PNG and WEBP files are accepted through the forms.
- Maximum upload size is 3 MB per image.
- Images are stored as files; only their filenames are saved in MySQL.
