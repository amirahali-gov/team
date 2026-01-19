<!DOCTYPE html>
<html>
    <head>
        <title>MYDNS Automated Response</title>
    </head>

    <body>
        <p> Good day Admin,</p><br>
        <p>This email serves to notify you that a new PBX pin has been assigned. Please see below for the necessary details to be entered into the PBX system:</p><br>

        <i><b><p>Owner: {{ $mailData->name }}</p></b></i>
        <i><b><p >Email: {{ $mailData->email}}</p></b></i>
        <i><b><p >PBX Pin: {{ $mailData->pin}}</p></b></i><br>
        <p>Best Wishes,</p>
        <p>MYDNS Teams Directory Services</p>
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="left" style="margin: 0;">
            <tr>
                <td style="padding-bottom: 16px;">
                    <a href="https://www.mydns.gov.tt/" target="_blank">
                        <img src="https://apps.mydns.gov.tt/images/mydns-footer.jpg" alt="Teams logo" width="300" style="display: block;">
                    </a>
                </td>
            </tr>
            <tr>
                <td>
                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="left">
                        <tr>
                            <td style="padding: 5px;">
                                <a href="https://www.facebook.com/mydnstt" target="_blank">
                                    <img src="https://apps.mydns.gov.tt/images/facebook.jpg" alt="Facebook" width="60" style="display: block;">
                                </a>
                            </td>
                            <td style="padding: 5px;">
                                <a href="https://www.instagram.com/mydnstt/" target="_blank">
                                    <img src="https://apps.mydns.gov.tt/images/instagram.jpg" alt="Instagram" width="60" style="display: block;">
                                </a>
                            </td>
                            <td style="padding: 5px;">
                                <a href="mailto:info.mydns@gov.tt">
                                    <img src="https://apps.mydns.gov.tt/images/mail.jpg" alt="Email" width="60" style="display: block;">
                                </a>
                            </td>
                            <td style="padding: 5px;">
                                <a href="https://www.youtube.com/channel/UC42pRzmyC2PXSGrJgZk83QQ" target="_blank">
                                    <img src="https://apps.mydns.gov.tt/images/youtube.jpg" alt="YouTube" width="60" style="display: block;">
                                </a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>