<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invitation Accepted</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
        .button { display: inline-block; padding: 10px 20px; background: #dc2626; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Invitation Accepted</h1>
        </div>
        <div class="content">
            <p>Hello {{ $invitation->sender->name }},</p>
            
            <p><strong>{{ $invitation->vendor->nama_perusahaan }}</strong> has accepted your invitation:</p>
            
            <div style="background: white; padding: 15px; border-left: 4px solid #dc2626; margin: 20px 0;">
                <h3>{{ $invitation->title }}</h3>
                <p>{{ $invitation->message }}</p>
            </div>
            
            @if($invitation->response_message)
            <p><strong>Their response:</strong> {{ $invitation->response_message }}</p>
            @endif
            
            <p>A cooperation request has been automatically created:</p>
            
            <div style="background: white; padding: 15px; margin: 20px 0;">
                <p><strong>Request ID:</strong> #{{ $cooperationRequest->id }}</p>
                <p><strong>Status:</strong> Pending Review</p>
            </div>
            
            <p>
                <a href="{{ route('staff.cooperation.show', $cooperationRequest->id) }}" class="button">
                    View Cooperation Request
                </a>
            </p>
        </div>
    </div>
</body>
</html>