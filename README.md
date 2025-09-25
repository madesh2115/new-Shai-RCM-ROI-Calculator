# Shai RCM Savings Calculator

A web-based calculator for estimating potential savings with Shai's Revenue Cycle Management solutions.

## Features

- **Real-time Calculations**: Instant savings estimates as users input data
- **Industry Defaults**: Smart fallbacks for missing inputs
- **Visual Analytics**: Interactive charts and breakdowns
- **Lead Capture**: Save results and contact information
- **Responsive Design**: Works on desktop and mobile devices
- **Print-Friendly**: Professional report formatting

## Installation

1. Clone or download the project files
2. Import `database.sql` into your MySQL database
3. Update database credentials in `includes/config.php`
4. Place files in your web server directory
5. Ensure PHP 8.1+ and MySQL are installed

## Database Setup

```sql
mysql -u root -p < database.sql
```
