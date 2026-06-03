<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Print Courier Status</title>
    <style>
        body{
            font-family:Arial, sans-serif;
            padding:20px;
        }
        table{
            width:100%;
            border-collapse:collapse;
        }
        th, td{
            border:1px solid #000;
            padding:10px;
            text-align:left;
        }
        h2{
            text-align:center;
        }
    </style>
</head>
<body onload="window.print()">

<h2>Courier Tracking Status</h2>

<table>
    <tr>
        <th>Consignment No</th>
        <td>{{ $courier->consignment_no }}</td>
    </tr>
    <tr>
        <th>Sender Name</th>
        <td>{{ $courier->sender_name }}</td>
    </tr>
    <tr>
        <th>Receiver Name</th>
        <td>{{ $courier->receiver_name }}</td>
    </tr>
    <tr>
        <th>From City</th>
        <td>{{ $courier->from_city }}</td>
    </tr>
    <tr>
        <th>To City</th>
        <td>{{ $courier->to_city }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ $courier->status }}</td>
    </tr>
    <tr>
        <th>Current Location</th>
        <td>{{ $courier->current_location }}</td>
    </tr>
    <tr>
        <th>Booking Date</th>
        <td>{{ $courier->booking_date }}</td>
    </tr>
    <tr>
        <th>Delivery Date</th>
        <td>{{ $courier->delivery_date }}</td>
    </tr>
    <tr>
        <th>Remarks</th>
        <td>{{ $courier->remarks }}</td>
    </tr>
</table>

</body>
</html>
