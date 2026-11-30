
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Monthly Salary</title>
</head>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="max-width: 600px; margin: auto; background: #ffffff; padding: 30px; border-radius: 8px;">

        <h2 style="color: #333333;">
            Monthly Salary Details
        </h2>

        <p>
            Dear {{ $employee->name }},
        </p>

        <p>
            Your salary details for
            <strong>{{ $salaryMonth->monthName }}</strong>
            are as follows:
        </p>

        <div style="background: #f8f9fa; padding: 20px; border-radius: 6px;">

            <p>
                <strong>Employee Name:</strong>
                {{ $employee->name }}
            </p>

            <p>
                <strong>Salary Month:</strong>
                {{ $salaryMonth->monthName }}
            </p>

            <p>
                <strong>Salary Amount:</strong>
                {{ number_format($salary->salaryAmount, 2) }}
            </p>

        </div>

        <p style="margin-top: 25px;">
            Thank you.
        </p>

        <p>
            <strong>Payroll System</strong>
        </p>

    </div>

</body>
</html>
