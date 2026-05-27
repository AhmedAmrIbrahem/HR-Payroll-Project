<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f5f7; color: #333; margin: 0; padding: 0; padding-top: 20px; }
        .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-top: 5px solid #696cff; }
        .header { padding: 25px; text-align: center; background-color: #f8f9fa; border-bottom: 1px solid #edf2f7; }
        .content { padding: 30px; line-height: 1.8; text-align: right; }
        .quote-box { background-color: #f5f5f9; border-right: 4px solid #696cff; padding: 15px; margin: 15px 0; border-radius: 4px; font-style: italic; color: #566a7f; font-size: 13px; }
        .reply-box { background-color: #e7e7ff; border-right: 4px solid #71dd37; padding: 15px; margin: 20px 0; border-radius: 4px; color: #333; font-weight: 500; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #a1acb8; background-color: #f8f9fa; border-top: 1px solid #edf2f7; }
    </style>
</head>
<body>
<div class="email-container">
    <div class="header">
        <h2 style="margin:0; color: #566a7f;">مرحباً، {{ $contact->name }}</h2>
    </div>
    <div class="content">
        <p>يسعدنا تواصلك معنا، وبناءً على استفسارك المرسل إلينا بخصوص
            <strong>{{ $contact->service_type == 1 ? 'استشارات HR' : 'خدمات توظيف' }}</strong>:</p>

        <div class="quote-box">
            <strong>:رسالتك الأصلية</strong><br>
            {{ $contact->message }}
        </div>

        <p>نود إفادتك بالرد التالي من القسم المختص:</p>

        <div class="reply-box">
            {!! nl2br(e($replyMessage)) !!}
        </div>

        <p>إذا كان لديك أي استفسار آخر، لا تتردد في الرد على هذا البريد مباشرة.</p>
        <p style="margin-top: 30px;">مع كامل تحياتنا،<br><strong>فريق عمل السيستم</strong></p>
    </div>
    <div class="footer">
        هذا البريد مرسل تلقائياً، يرجى عدم مشاركة بياناتك السرية. © {{ date('Y') }} {{ config('app.name') }}
    </div>
</div>
</body>
</html>
