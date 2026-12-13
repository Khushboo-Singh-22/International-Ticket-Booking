# International Ticket Booking with Currency Conversion

## Project Description

The International Ticket Booking System is a PHP-based web application that calculates international ticket fares by converting the base fare from USD into the selected destination country's currency.

The system also calculates additional seat charges, service charges, and 18% tax to display the final ticket amount.

## Features

- Enter Passenger Name
- Enter Base Fare in USD
- Select Seat Type:
  - Economy
  - Premium
  - Business
- Select Additional Services:
  - Meal
  - Extra Baggage
- Select Destination Country:
  - India
  - UK
  - Japan
- Payment Password Input
- Add Comments
- Automatic Currency Conversion
- Automatic Tax Calculation (18%)
- Display Final Ticket Fare

## Currency Conversion Rates

| Country | Currency | Rate per USD |
|---|---|---:|
| India | INR (₹) | 83 |
| UK | GBP (£) | 0.78 |
| Japan | JPY (¥) | 150 |

*Note: These are fixed practice rates, not live exchange rates.*

## Seat Charges

| Seat Type | Additional Charge |
|---|---:|
| Economy | $0 |
| Premium | $100 |
| Business | $200 |

## Additional Service Charges

| Service | Additional Charge |
|---|---:|
| Meal | $20 |
| Extra Baggage | $35 |

## Tax Calculation

The application adds 18% tax after converting the total fare into the destination currency.

```text
Total USD = Base Fare + Seat Charges + Service Charges

Converted Fare = Total USD × Currency Rate

Tax = Converted Fare × 18%

Final Amount = Converted Fare + Tax
```

## Example Calculation

Suppose a passenger selects:

- Passenger Name: Rahul
- Base Fare: $500
- Seat Type: Premium
- Additional Services: Meal, Extra Baggage
- Destination: India

Calculation:

- Base Fare = $500
- Premium Seat = $100
- Meal = $20
- Extra Baggage = $35
- Total Fare = $655
- Converted Fare = $655 × 83 = ₹54,365
- Tax = ₹9,785.70

**Final Amount = ₹64,150.70**

## Technologies Used

- PHP
- HTML5
- CSS3

## Project Structure

```text
International-Ticket-Booking/
│
├── index.php
├── style.css
└── README.md
```

## How to Run the Project

1. Install and open XAMPP.
2. Copy the project folder into `C:\xampp\htdocs\`.
3. Start Apache from the XAMPP Control Panel.
4. Open your browser.
5. Visit:

```text
http://localhost/International-Ticket-Booking/
```

## PHP Concepts Used

- Variables
- User-Defined Functions
- Switch Statement
- If-Else Conditions
- Arrays
- Foreach Loop
- POST Method
- In_array() Function
- Array_diff() Function
- Arithmetic Operations
- Currency Conversion
- Tax Calculation
- Form Validation

## Database

This project does not require a database. It uses PHP form handling to calculate and display the ticket fare dynamically.

## Future Improvements

- Integrate live currency exchange rates.
- Implement secure payment processing.
- Add actual payment password verification.
- Store booking details in a database.
- Add more international destinations.
- Generate downloadable booking invoices.

## Author

Khushboo Singh
