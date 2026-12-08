# Test Plan — Online Football Club Management

| No. | Test | Steps / input | Expected result |
|---:|---|---|---|
| 1 | Registration success | Register with a new username, valid email and password of 8+ characters | Account is created and login page appears |
| 2 | Duplicate registration | Register using an existing email or username | Duplicate account is rejected |
| 3 | Invalid email | Submit an invalid email address | Validation error is displayed |
| 4 | Short password | Submit a password shorter than 8 characters | Validation error is displayed |
| 5 | Login success | Log in using correct credentials | User reaches dashboard |
| 6 | Login failure | Enter an incorrect password | Login is rejected |
| 7 | Authentication protection | Open `players.php` while logged out | User is redirected to login |
| 8 | Add player | Add a player with valid details and a unique jersey number | Player appears in player list |
| 9 | Duplicate jersey | Add another player using an existing jersey number | Duplicate jersey is rejected |
| 10 | Edit player | Change a player's position and save | Updated position appears |
| 11 | Delete player | Delete a player and confirm | Player is removed |
| 12 | Add match | Submit opponent, date, venue and result | Match appears in match list |
| 13 | Add training | Submit date, focus area and attendance | Training appears in history |
| 14 | CSRF validation | Submit a form without a valid CSRF token | Request is rejected |
| 15 | JSON search | Request `/api/players_search.php?q=Alex` while logged in | JSON array of matching players is returned |

Record actual results and screenshots during testing before submission.
