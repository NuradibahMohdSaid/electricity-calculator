# Electricity Consumption Calculator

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