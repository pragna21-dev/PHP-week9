# PHP OOP & Array Functions – Practice Exercises

## Project Overview

A collection of PHP exercises to practise Object-Oriented Programming (OOP), object relationships, inheritance, polymorphism and PHP array functions.

**Requirements:**
- PHP
- Linux / Ubuntu terminal
- No framework
- No browser – run exercises from the command line.

---

## Exercise 1 – Ticket Class

Create a `Ticket` class with the following properties:

| Property | Description |
|---|---|
| subject | Ticket subject |
| priority | high, medium, low |
| status | open, pending, closed |
| created_date | Ticket creation date |

**Requirements:**
- Create a constructor to initialize properties.
- Create a method that returns a one-line ticket summary.
- Create multiple Ticket objects.

**Expected outcome:** Create Ticket objects and display their summaries.

---

## Exercise 2 – Agent Class & Object Relationship

Create an `Agent` class.

**Requirements:**
- An Agent can have multiple Ticket objects assigned to them.
- A Ticket can be assigned to an Agent.
- Model the relationship using plain PHP objects.
- Display agent information and assigned ticket information.

**Concepts to learn:**
- Classes and objects
- Has-A relationship
- Aggregation
- Object properties and methods

**Expected outcome:** An Agent can display all assigned tickets.

---

## Exercise 3 – Abstract Class & Polymorphism

Create an abstract `Notification` class with an abstract method:

- `send()`

Create two child classes:

1. `EmailNotification`
2. `SmsNotification`

**Requirements:**
- Both classes must extend `Notification`.
- Implement `send()` differently in each child class.
- Create objects of both child classes.
- Call both implementations through a parent-type variable.

**Concepts to learn:**
- Abstract classes
- Inheritance
- Method overriding
- Runtime polymorphism

**Expected outcome:** Email and SMS notifications produce different outputs through the same method.

---

## Exercise 4 – PHP Array Functions

Create an array containing 20 Ticket objects.

Use the following PHP array functions:

| Function | Task |
|---|---|
| `array_filter()` | Filter tickets by status and count open tickets. |
| `array_reduce()` | Group tickets by priority. |
| `array_map()` | Transform ticket information, such as extracting subjects. |
| `usort()` | Sort tickets by created date. |

**Requirements:**
- Count open tickets.
- Group tickets into High, Medium and Low priority.
- Sort tickets by creation date (newest first).

**Expected outcome:** Display filtered, grouped, transformed and sorted ticket information.

---

## Exercise 5 – Loose vs Strict Comparison

Practise the difference between PHP comparison operators:

- `==` – Loose comparison
- `===` – Strict comparison
## Learning Checklist

- [ ] Exercise 1 – Ticket class and constructor
- [ ] Exercise 2 – Agent class and aggregation
- [ ] Exercise 3 – Abstract class and polymorphism
- [ ] Exercise 4 – Array functions
- [ ] Exercise 5 – Loose and strict comparison

