<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 700px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px solid #4f46e5;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #4f46e5;
            margin: 0 0 10px 0;
            font-size: 32px;
        }
        .success-badge {
            background-color: #10b981;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
        }
        .reference-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
        .reference-box .label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        .reference-box .value {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .section {
            margin: 25px 0;
            padding: 20px;
            background-color: #f9fafb;
            border-radius: 8px;
            border-left: 4px solid #4f46e5;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
            margin: 0 0 15px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #6b7280;
        }
        .info-value {
            color: #1f2937;
            text-align: right;
        }
        .price-section {
            background-color: #fffbeb;
            border-left: 4px solid #f59e0b;
        }
        .total-row {
            font-size: 20px;
            font-weight: bold;
            color: #4f46e5;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px solid #4f46e5;
        }
        .important-notice {
            background-color: #fef3c7;
            border: 2px solid #f59e0b;
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .important-notice strong {
            color: #f59e0b;
        }
        .footer {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 2px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        .greeting {
            font-size: 18px;
            color: #1f2937;
            margin-bottom: 15px;
        }
        .icon {
            font-size: 24px;
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏨 SUBO Hotel</h1>
            <div class="success-badge">✓ BOOKING CONFIRMED</div>
        </div>
        
        <p class="greeting">Dear {{ $booking->full_name }},</p>
        
        <p>Thank you for choosing SUBO Hotel! We're thrilled to confirm your reservation. Your booking has been successfully processed and we look forward to welcoming you.</p>
        
        <div class="reference-box">
            <div class="label">Your Booking Reference Number</div>
            <div class="value">{{ $booking->reference_no }}</div>
        </div>
        
        <!-- Guest Information -->
        <div class="section">
            <div class="section-title"><span class="icon">👤</span>Guest Information</div>
            <div class="info-row">
                <span class="info-label">Name:</span>
                <span class="info-value">{{ $booking->full_name }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $booking->email }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Phone:</span>
                <span class="info-value">{{ $booking->phone }}</span>
            </div>
            @if($booking->address)
            <div class="info-row">
                <span class="info-label">Address:</span>
                <span class="info-value">{{ $booking->address }}</span>
            </div>
            @endif
        </div>
        
        <!-- Booking Details -->
        <div class="section">
            <div class="section-title"><span class="icon">📅</span>Booking Details</div>
            <div class="info-row">
                <span class="info-label">Room Type:</span>
                <span class="info-value">{{ $booking->roomTypeLabel() }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-in Date:</span>
                <span class="info-value">{{ $booking->check_in_date->format('l, F j, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Check-out Date:</span>
                <span class="info-value">{{ $booking->check_out_date->format('l, F j, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Duration:</span>
                <span class="info-value">{{ $booking->nights }} {{ Str::plural('night', $booking->nights) }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Number of Rooms:</span>
                <span class="info-value">{{ $booking->number_of_rooms }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Number of Guests:</span>
                <span class="info-value">{{ $booking->number_of_guests }}</span>
            </div>
            @if($booking->special_requests)
            <div class="info-row">
                <span class="info-label">Special Requests:</span>
                <span class="info-value">{{ $booking->special_requests }}</span>
            </div>
            @endif
        </div>
        
        <!-- Add-ons -->
        @if($booking->add_breakfast || $booking->add_airport_transfer)
        <div class="section">
            <div class="section-title"><span class="icon">➕</span>Additional Services</div>
            @if($booking->add_breakfast)
            <div class="info-row">
                <span class="info-label">Breakfast:</span>
                <span class="info-value">✓ Included</span>
            </div>
            @endif
            @if($booking->add_airport_transfer)
            <div class="info-row">
                <span class="info-label">Airport Transfer:</span>
                <span class="info-value">✓ Included</span>
            </div>
            @endif
        </div>
        @endif
        
        <!-- Pricing Breakdown -->
        <div class="section price-section">
            <div class="section-title"><span class="icon">💰</span>Payment Summary</div>
            <div class="info-row">
                <span class="info-label">Room Charges:</span>
                <span class="info-value">₱{{ number_format($booking->room_subtotal, 2) }}</span>
            </div>
            @if($booking->addons_subtotal > 0)
            <div class="info-row">
                <span class="info-label">Additional Services:</span>
                <span class="info-value">₱{{ number_format($booking->addons_subtotal, 2) }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="info-label">VAT (12%):</span>
                <span class="info-value">₱{{ number_format($booking->vat_amount, 2) }}</span>
            </div>
            <div class="info-row total-row">
                <span class="info-label">Total Amount:</span>
                <span class="info-value">₱{{ number_format($booking->total_amount, 2) }}</span>
            </div>
        </div>
        
        <div class="important-notice">
            <strong>📋 Important Information:</strong>
            <ul style="margin: 10px 0 0 20px;">
                <li>Please keep this booking reference number for your records</li>
                <li>Check-in time: 2:00 PM | Check-out time: 12:00 PM</li>
                <li>Please bring a valid ID matching your booking details</li>
                <li>For any changes or inquiries, contact us at least 48 hours before check-in</li>
            </ul>
        </div>
        
        <p>We're excited to host you at SUBO Hotel. If you have any questions or need to modify your booking, please don't hesitate to contact us.</p>
        
        <div class="footer">
            <p><strong>SUBO Hotel</strong></p>
            <p>📧 {{ config('mail.from.address') }} | 📞 Contact Support</p>
            <p>&copy; {{ date('Y') }} SUBO Hotel. All rights reserved.</p>
            <p style="margin-top: 15px; font-size: 12px;">This is an automated confirmation email. Please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>
