<?php if (!defined('INCLUDED_FROM_MAIN')) die('Direct access not permitted'); ?>
<div class="panel panel-info">
    <div class="panel-heading">
        <h3 class="panel-title">Information du compteur</h3>
    </div>
    <div class="panel-body">
        <table width="100%" border="0" cellpadding="0" cellspacing="0" bordercolor="#000000">
            <tr>
                <td width="47%">
                    <table width="100%" border="0.5" cellspacing="0" cellpadding="0">
                        <tr>
                            <td width="18%"><strong>Ancien Index</strong></td>
                            <td class="column" width="21%"><strong>Nouveau Index</strong></td>
                            <td class="column" width="18%"><strong>Consommation</strong></td>
                            <td class="column" width="13%"><strong>Facture N°</strong></td>
                            <td class="column" width="12%"><strong>Ampere</strong></td>
                            <td class="column" width="18%"><strong>Compteur N°</strong></td>
                        </tr>
                        <tr>
                            <td><span style="width:36%"><?php echo $data5['n']; ?> KWH</span></td>
                            <td class="column"><span style="width:36%"><?php echo $data5['nf']; ?> KWH</span></td>
                            <td class="column"><span style="width:36%"><?php echo $data5['cons']; ?> KWH</span></td>
                            <td class="column"><span style="width:36%"><?php echo $data5['nfacture']; ?></span></td>
                            <td class="column"><span style="width:36%"><?php echo $data5['amperage']; ?></span></td>
                            <td class="column"><span style="width:36%"><?php echo $data5['ncompteur']; ?></span></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</div>