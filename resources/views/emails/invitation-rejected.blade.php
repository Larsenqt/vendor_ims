<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invitation Rejected</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #dc2626; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f9fafb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Invitation Rejected</h1>
        </div>
        <div class="content">
            <p>Hello {{ $invitation->sender->name }},</p>
            
            <p><strong>{{ $invitation->vendor->nama_perusahaan }}</strong> has rejected your invitation:</p>
            
            <div style="background: white; padding: 15px; border-left: 4px solid #dc2626; margin: 20px 0;">
                <h3>{{ $invitation->title }}</h3>
            </div>
            
            @if($invitation->response_message)
            <p><strong>Their response:</strong> {{ $invitation->response_message }}</p>
            @endif
        </div>
    </div>
</body>
</html>