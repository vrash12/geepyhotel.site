<!doctype html>
<html>
  <body style="font-family:Arial,Helvetica,sans-serif; line-height:1.5;">
    <h2>Verify your email</h2>
    <p>Your verification code is:</p>
    <p style="font-size:28px; font-weight:bold; letter-spacing:2px;">{{ $code }}</p>
    <p>This code expires in {{ $minutes }} minutes.</p>
    <p>Thanks,<br>{{ config('app.name') }}</p>
  </body>
</html>
