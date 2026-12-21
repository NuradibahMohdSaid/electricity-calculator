# Electricity Calculator

A simple web page that calculates power, energy and the total electricity charge, based on the voltage, current and current rate entered by the user.

Built with **plain PHP (vanilla)** and **Bootstrap 4**.

## Formula

- **Power (W)** = Voltage (V) × Current (A)
- **Energy (kWh)** = Power × Hour / 1000
- **Total (RM)** = Energy (kWh) × (Current Rate / 100)

The current rate is entered in **sen/kWh** and is divided by 100 to change it to RM.

## Features

- Enter voltage, current and current rate
- Shows power (kW) and rate (RM)
- Shows a table of energy and total charge for every hour, from 1 to 24 hours (per hour and per day)
- Shows an error message if the input is not a number

## How to Run

1. Install PHP.
2. Open the project folder in a terminal and run:

   ```
   php -S localhost:8000
   ```

3. Open **http://localhost:8000/index.php** in a browser.

You can also use XAMPP: put the files in `C:\xampp\htdocs\` and start Apache.

## Example

| Input | Value |
|---|---|
| Voltage | 19 V |
| Current | 3.24 A |
| Current Rate | 21.80 sen/kWh |

Result:

- Power: 0.06156 kW
- Rate: RM 0.218
- Total for 1 hour: RM 0.01
- Total for 24 hours: RM 0.32

## Files

- `index.php` - the calculator (form, calculation and result table)
- `README.md` - this file
