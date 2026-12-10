# Test Plan

| ID | Type | Steps | Expected result |
|---|---|---|---|
| TC01 | Happy | Open home page | Artists and services display in responsive layout |
| TC02 | Happy | Register with valid unique details | Account is created and login page appears |
| TC03 | Failure | Register with duplicate email | Duplicate email error appears |
| TC04 | Failure | Register with password shorter than 8 characters | Password validation error appears |
| TC05 | Happy | Login with valid client credentials | Session starts and home page opens |
| TC06 | Failure | Login with wrong password | HTTP 401 and invalid login error |
| TC07 | Happy | Submit valid future booking | Booking saved as pending and displayed |
| TC08 | Failure | Submit booking with past date | Date validation error appears |
| TC09 | Failure | Submit booking without CSRF token | HTTP 403 response |
| TC10 | Happy | Cancel pending booking | Status becomes cancelled |
| TC11 | Happy | Type “bridal” in live search | Fetch API returns matching JSON services |
| TC12 | Failure | Search an unmatched term | API returns success and an empty data array |
| TC13 | Happy | Log in as admin and add an artist | Artist row is created |
| TC14 | Happy | Update and delete a service | Service is updated, then deleted |
| TC15 | Failure | Add artist with negative rate | Server validation rejects record |
| TC16 | Security | Insert `<script>` as artist name | Browser shows escaped text, not script execution |
