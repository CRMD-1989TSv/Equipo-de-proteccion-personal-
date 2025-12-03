@foreach($valesRegistrados as $vale)
@if($vale->aceptadaPorMi && $vale->solicitadoPorMi)
<script src="https://kit.fontawesome.com/1bf0086160.js" crossorigin="anonymous"></script>
<title>Ip Links Email</title>
Vale Numero: {{ $vale->valeNumero }}
Vale Solicitante: {{ $vale->valeSolicitante }}
Vale Area: {{ $vale->valeArea }}


@endif
@endforeach
<script src="https://kit.fontawesome.com/1bf0086160.js" crossorigin="anonymous"></script>
<title>Ip Links Email</title>
<style type="text/css">
    body {
        margin: 0;
        padding: 0;
        min-width: 100% !important;
    }

    img {
        height: auto;
    }

    .content {
        width: 100%;
        max-width: 600px;
    }

    .header {
        padding: 10px 30px 10px 30px;
    }

    .innerpadding {
        padding: 30px 30px 30px 30px;
    }

    .borderbottom {
        border-bottom: 1px solid #1678dfff;
    }

    .subhead {
        font-size: 15px;
        color: #458ebcff;
        font-family: sans-serif;
        letter-spacing: 10px;
    }

    .h1 {
        color: #15bbf7ff;
        font-family: sans-serif;
    }

    .h2,
    .bodycopy {
        color: #153643;
        font-family: sans-serif;
    }

    .h1 {
        font-size: 33px;
        line-height: 38px;
        font-weight: bold;
    }

    .h2 {
        padding: 0 0 15px 0;
        font-size: 24px;
        line-height: 28px;
        font-weight: bold;
    }

    .bodycopy {
        font-size: 16px;
        line-height: 22px;
    }

    .button {
        text-align: center;
        font-size: 18px;
        font-family: sans-serif;
        font-weight: bold;
        padding: 0 30px 0 30px;
    }

    .button a {
        color: #ffffff;
        text-decoration: none;
    }

    .footer {
        padding: 20px 30px 15px 30px;
    }

    .footercopy {
        font-family: sans-serif;
        font-size: 14px;
        color: #ffffff;
    }

    .footercopy a {
        color: #54b6f7ff;
        text-decoration: underline;
    }

    @media only screen and (max-width: 550px),
    screen and (max-device-width: 550px) {
        body[yahoo] .hide {
            display: none !important;
        }

        body[yahoo] .buttonwrapper {
            background-color: transparent !important;
        }

        body[yahoo] .button {
            padding: 0px !important;
        }

        body[yahoo] .button a {
            background-color: #effb41;
            padding: 15px 15px 13px !important;
        }

        body[yahoo] .unsubscribe {
            display: block;
            margin-top: 20px;
            padding: 10px 50px;
            background: #2f3942;
            border-radius: 5px;
            text-decoration: none !important;
            font-weight: bold;
        }
    }
</style>

<table width="100%" bgcolor="#ffffff" border="0" cellpadding="0" cellspacing="0">
    <tr>
        <td>
            <table bgcolor="#ffffff" width="100%" class="content" align="center" cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td bgcolor="#6aade4ff" class="header">
                        <table width="100%" align="left" border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                <td height="70" style="padding: 0 2px 2px 0;">
                                    <img class="fix" src="img/ipletrasblco.png" width="100" height="100" border="0" alt="" />

                                </td>
                            </tr>
                        </table>

                        <table class="col425" align="left" border="0" cellpadding="0" cellspacing="0" style="width: 100%; max-width: 425px;">
                            <tr>
                                <td height="70">
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td class="subhead" style="padding: 0 0 0 3px;">
                                                Peticion
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="h1" style="padding: 5px 0 0 0;">
                                                Vale de EPP
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="innerpadding borderbottom">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                                <td class="h2">
                                    {{$vale->valeNumeroepp}}
                                </td>
                            </tr>
                            <tr>
                                <td class="bodycopy">
                                    IP Links Telecomunicaciones ha solicitado: <strong> {{$vale->valeEnombre}} </strong> de EPP con medida <strong> {{$vale->valeTalla}} </strong> con el <strong> Numero Economico {{$vale->valeNumeroepp}} </strong>
                                    y <strong> solicitando solamente: {{$vale->valeUnidades}} pieza </strong>.
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="innerpadding borderbottom">
                        <table class="col380" align="left" border="0" cellpadding="0" cellspacing="0" style="width: 100%; max-width: 380px;">
                            <tr>
                                <td>
                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                        <tr>
                                            <td class="bodycopy">
                                                <!-- Recuerde iniciar sesion con su usuario y contraseña para <strong> aceptar/rechazar </strong> la peticion del vale, una vez realizada esta accion no habra manera de cancelar el vale, favor de verificar los datos <strong> cuidadosamente </strong>. -->
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 20px 0 0 0;">
                                                <table class="buttonwrapper" bgcolor="#19a1f6ff" border="0" cellspacing="0" cellpadding="0">
                                                   
                                                </table>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="footer" bgcolor="#519de8ff">
                        <table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                                <td align="center" class="footercopy">
                                    Ip Links Telecomunicaciones<br />
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>