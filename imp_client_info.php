<?php if (!defined('INCLUDED_FROM_MAIN')) die('Direct access not permitted'); ?>
<table width="98%" border="1">
    <tr>
        <td>
            <table width="93%" border="0.5" align="center" cellpadding="0" cellspacing="0">
                <tr>
                    <td width="29%">Nom du client :</td>
                    <td width="71%">
                        <font color="#000000">
                            <?php $client = substr($data5['nomprenom'], 0, 22); echo $client; ?>
                        </font>
                    </td>
                </tr>
                <tr>
                    <td>Adresse :</td>
                    <td>
                        <span style="width: 40%; text-align: left">
                            <span style="width:36%"><?php echo substr($data5['ville'], 0, 15); ?></span>
                            <span style="width:36%"><?php echo substr($data5['quartier'], 0, 11); ?></span>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td>ID Client :</td>
                    <td>
                        <span style="width:36%">
                            <?php
                            $Codebare = $data5['id'];
                            echo $data5['id'];
                            ?>
                            Type de compteur : <?php echo $data5['typecompteur']; ?>
                        </span>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><img src="codeBarre.php?Code=<?=$Codebare?>"></td>
                </tr>
            </table>
        </td>
    </tr>
</table>