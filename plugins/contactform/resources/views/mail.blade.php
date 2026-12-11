@include('elements.markdown-editor')
<!DOCTYPE html>
<html>
<head>
    <title>Mail</title>
</head>
<body>
<p>
    <b>{{ trans('contactform::messages.name') }} :</b> {{ $mailData['name'] }}<br>
    <b>{{ trans('contactform::messages.email') }}:</b> <a href="mailto:{{ $mailData['from'] }}">{{ $mailData['from'] }}</a><br>
    <b>{{ trans('contactform::messages.date') }}:</b> {{ format_date_compact(now()) }}<br>
    <b>{{ trans('contactform::messages.subject') }}:</b> {{ $mailData['subject'] }}
</p>
<hr>
<br>
<p>{!! nl2br(e($mailData['message'])) !!}</p>
<br>
<p>
--------------------------------------------------------------------
<br>    
<b>{{ trans('contactform::messages.foo') }} - {{ site_name() }}</b>
</p>
</body>
</html>