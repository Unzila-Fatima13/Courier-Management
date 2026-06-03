<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $shipment->tracking_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 0;
            background: #fff;
            -webkit-print-color-adjust: exact;
        }

        .invoice-container {
            width: 100%;
            max-width: 800px;
            margin: auto;
            padding: 30px;
            box-sizing: border-box;
        }

        /* Compact Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .brand-logo {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .brand-logo span { color: #3b82f6; }

        .receipt-label {
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 5px;
            color: #cbd5e1;
        }

        /* Info Bar */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .meta-box {
            background: #f8fafc;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid #f1f5f9;
        }

        .meta-box span {
            display: block;
            font-size: 9px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .meta-box p { margin: 0; font-size: 13px; font-weight: 700; }

        /* Address Grid */
        .address-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 30px;
        }

        .address-col h2 {
            font-size: 11px;
            text-transform: uppercase;
            color: #3b82f6;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .address-col p { margin: 3px 0; font-size: 13px; line-height: 1.4; }
        .address-col .name { font-size: 15px; font-weight: 700; color: #0f172a; }

        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        .data-table th {
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table td { padding: 15px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; }

        /* Total & Signature Row */
        .footer-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .total-box {
            background: #0f172a;
            color: #fff;
            padding: 15px 25px;
            border-radius: 12px;
            text-align: right;
        }

        .total-box span { font-size: 10px; color: #94a3b8; display: block; }
        .total-box h3 { margin: 0; font-size: 20px; font-weight: 800; }

        .signature-area {
            width: 180px;
            text-align: center;
            margin-top: 20px;
        }

        .sig-line { border-top: 1px solid #0f172a; margin-bottom: 5px; }
        .sig-text { font-size: 10px; font-weight: 700; text-transform: uppercase; color: #64748b; }

        /* Terms and Conditions - Professional Box */
        .terms-box {
            background: #fdfdfd;
            border: 1px dashed #e2e8f0;
            padding: 15px;
            border-radius: 10px;
        }

        .terms-box h4 {
            margin: 0 0 8px 0;
            font-size: 11px;
            color: #1e293b;
            text-transform: uppercase;
        }

        .terms-box ul {
            margin: 0;
            padding-left: 15px;
            font-size: 10px;
            color: #64748b;
            line-height: 1.5;
        }

        @media print {
            body { padding: 0; }
            .invoice-container { padding: 20px; max-width: 100%; }
            .total-box { background: #000 !important; color: #fff !important; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="invoice-container">
    
    <header class="header">
        <div class="brand-logo">Courier<span>Pro</span></div>
        <div class="receipt-label">Official Receipt</div>
    </header>

    <div class="meta-grid">
        <div class="meta-box">
            <span>Tracking ID</span>
            <p>{{ $shipment->tracking_number }}</p>
        </div>
        <div class="meta-box">
            <span>Shipment Date</span>
            <p>{{ date('d-M-Y') }}</p>
        </div>
        <div class="meta-box">
            <span>Category</span>
            <p>{{ $shipment->type }}</p>
        </div>
    </div>

    <div class="address-section">
        <div class="address-col">
            <h2>Sender Information</h2>
            <p class="name">{{ $shipment->sender_name }}</p>
            <p>{{ $shipment->sender_phone }}</p>
            <p>{{ $shipment->sender_address }}</p>
            <p><strong>{{ $shipment->from_city }}</strong></p>
        </div>
        <div class="address-col">
            <h2>Recipient Information</h2>
            <p class="name">{{ $shipment->receiver_name }}</p>
            <p>{{ $shipment->receiver_phone }}</p>
            <p>{{ $shipment->receiver_address }}</p>
            <p><strong>{{ $shipment->to_city }}</strong></p>
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="60%">Service Description</th>
                <th>Weight</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div style="font-weight: 700;">Logistics & Package Handling</div>
                    <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Standard door-to-door delivery service.</div>
                </td>
                <td>{{ $shipment->weight }} KG</td>
                <td style="text-align: right; font-weight: 700;">PKR {{ number_format($shipment->charges, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer-row">
        <div class="signature-area">
            <div class="sig-line"></div>
            <div class="sig-text">Authorized Stamp</div>
        </div>
        <div class="total-box">
            <span>Grand Total (Net)</span>
            <h3>PKR {{ number_format($shipment->charges, 2) }}</h3>
        </div>
    </div>

    <div class="terms-box">
        <h4>Terms & Conditions</h4>
        <ul>
            <li>This is a computer-generated receipt and does not require a physical signature for validity.</li>
            <li>Shipment claims for damage must be reported within 24 hours of delivery with original packaging.</li>
            <li>CourierPro is not liable for delays caused by weather conditions or unforeseen government regulations.</li>
            <li>The sender declares that the parcel does not contain any prohibited, illegal, or hazardous materials.</li>
            <li>Our maximum liability for loss/damage is limited to the declared value or PKR 5,000 (whichever is less).</li>
        </ul>
    </div>

    <div style="text-align: center; margin-top: 20px; font-size: 9px; color: #94a3b8; letter-spacing: 1px;">
        THANK YOU FOR CHOOSING COURIERPRO • SUPPORT@COURIERPRO.COM
    </div>

</div>

</body>
</html>