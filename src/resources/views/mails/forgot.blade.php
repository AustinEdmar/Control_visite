
<p>Ola {{ $user->first_name}}, </p>
     <p>Você requisitou a alteração de senha da sua conta no {{ config('app.name')}}. por favor, clique no link abaixo.</p>

     <table role="presentation" border="0" cellpadding="0" cellpadding="0" class="btn btn-primary"> 
        <tbody>
            <tr>
                <td align="center">
                    <table role="presentation" border="0" cellpadding="0" >
                        <tbody>
                            <tr>
                                <td>
                                    <a href="{{ $resetPasswordLink }}" target="_blank">REDEFINIR SENHA</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </td>
            </tr>
        </tbody>
     </table>

     <P>OU, simplesmente copie e cole o link abaixo no seu navegador</P>
     <p>{{ $resetPasswordLink }}</p>
