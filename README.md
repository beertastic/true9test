<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

## True 9 payroll test

### Brief

Your task is to write the functionality that determines the dates
employee’s salaries are to be paid.

Payday is the second-to-last day of the month. If this date falls on
a weekend, then payday is the Friday before the weekend.

It takes four working days for the employee to receive their salary
after payment has been sent.

### Reqeusted tasks

- Create an API endpoint that accepts a year and a month and returns the
employee’s payday and the day we have to make payment.
- Create a frontend that utilises this API endpoint.
- Create tests to verify the functionality of the API and Frontend.
- Provide a reproducible development environment for us to run your code
and tests in.
- Create a readme documenting how we run your code and tests.

### Factors to consider
 - Always think about life outside of this scope. What factors might need to be considered a week, month, year from now.
 - The spec does not state that I am to manage multiple users as its' a date check, not user specific,
but it can be assumed that there will be more than 1 user and they might potentially have different requirements down the line once the app grows.
 - This system should ideally be behind some kind of auth. But it's not essential to prove PoC.
 - While date format can be stated in docs, we should perhaps add human error handling for incorrect date formats.  (30/12 is clearly 30th of dec, not 12th of 30tember etc) but we should encourage (force) users to conform to stands required by the app.
 - create APi versions from the get go for easier updating down the line. 

## Let's get started!

### Set up
TODO
Api tool (Postman etc)
Must have these settings (but not limited to, I'm not sure what system you're on)

### header
 - Accept: application/json

### body
 - year: 1234
 - month: 12

### Api endpints

api/v1/payday_lookup
Attributes:
 - year (int) - YYYY
 - month (int)- MM
 - user_id (int) (optional) - XXXXXXX

Returns:

 - status (string) - success/error
 - payroll_date (date) - YYYY-MM-DD
 - payment_date (date) - YYYY-MM-DD 

## TODO

 - better error handling (at least more consistent)
 - Add date ranges to config file for easier changing.
 - Pretty up the UI to help demonstrate the workings to non tech folk who don't use Postman etc.
