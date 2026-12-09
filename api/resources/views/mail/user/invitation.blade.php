@component('mail::message')

# Invitation to Join {{ $workspaceName }} on IncoForm

Hello,

You have been invited to join the workspace "{{ $workspaceName }}" on IncoForm, a platform that simplifies form creation and data collection. With IncoForm, you can easily create, distribute, and manage forms for any purpose.

To join us, please click the button below.

@component('mail::button', ['url' => $inviteLink])
Accept Invitation
@endcomponent

Looking forward to having you on board.

Best Regards,
The IncoForm Team

@endcomponent