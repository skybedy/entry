<?php
    $id_meny = 1;
    $typ_prihlasky = 1;
    $tricka = Array();
    $tricka['M-S-C'] = 'Pánské S,černé';
    $tricka['M-M-C'] = 'Pánské M,černé';
    $tricka['M-L-C'] = 'Pánské L,černé';
    $tricka['M-XL-C'] = 'Pánské XL,černé';
    $tricka['M-XXL-C'] = 'Pánské XXL,černé';
    $tricka['Z-S-C'] = 'Dámské S,černé';
    $tricka['Z-M-C'] = 'Dámské M,černé';
    $tricka['Z-L-C'] = 'Dámské L,černé';
    $tricka['Z-XL-C'] = 'Dámské XL,černé';
    $tricka['M-S-M'] = 'Pánské S,modré';
    $tricka['M-M-M'] = 'Pánské M,modré';
    $tricka['M-L-M'] = 'Pánské L,modré';
    $tricka['M-XL-M'] = 'Pánské XL,modré';
    $tricka['M-XXL-M'] = 'Pánské XXL,modré';
    $tricka['Z-S-M'] = 'Dámské S,modré';
    $tricka['Z-M-M'] = 'Dámské M,modré';
    $tricka['Z-L-M'] = 'Dámské L,modré';
    $tricka['Z-XL-M'] = 'Dámské XL,modré';
    $tricka['M-S-I'] = 'Pánské S,mintové';
    $tricka['M-M-I'] = 'Pánské M,mintové';
    $tricka['M-L-I'] = 'Pánské L,mintové';
    $tricka['M-XL-I'] = 'Pánské XL,mintové';
    $tricka['M-XXL-I'] = 'Pánské XXL,mintové';
    $tricka['Z-S-I'] = 'Dámské S,mintové';
    $tricka['Z-M-I'] = 'Dámské M,mintové';
    $tricka['Z-L-I'] = 'Dámské L,mintové';
    $tricka['Z-XL-I'] = 'Dámské XL,mintové';
    
    
?>

<input type="hidden" name="typ_prihlasky" value="<?php echo $typ_prihlasky ?>" />
<input type="hidden" name="id_meny" value="<?php echo $id_meny ?>" />
<input type="hidden" name="zaplaceno" value="nezaplaceno" />
<input type="hidden" name="poradi_podzavodu" value="<?php echo $poradi_podzavodu ?>" />
<input type="hidden" name="tricko" value="bez" />


<div class="form-group">
    <label>Jméno</label>
    <input type="text" name="jmeno_1" class="form-control required" placeholder="Jméno" value="<?php echo (isset($udaje['jmeno_1'])) ? ($udaje['jmeno_1']) : ('') ?>" />
</div>

<div class="form-group">
<label>Příjmení</label>
    <input  type="text" name="prijmeni_1" class="form-control required" placeholder="Příjmení" value="<?php echo (isset($udaje['prijmeni_1'])) ? ($udaje['prijmeni_1']) : ('') ?>" />
</div>

<div class="form-group">
    <label>Tým/Oddíl/Místo bydliště</label>

<input  type="text" name="prislusnost" class="form-control required" placeholder="Oddíl nebo místo bydliště" value="<?php echo (isset($udaje['prislusnost'])) ? ($udaje['prislusnost']) : ('') ?>" />
</div>


<div class="row">
    <div class="col-lg-4">
	<div class="form-group"> 
    <label>Ročník</label>

	    <select name="rok_narozeni" class="form-control required placeholder">
		<option value="" selected disabled>Rok narození</option>
		<?php
		    for($j=1925;$j<=2023;$j++){
			    echo '<option value="'.$j.'" '.((isset($udaje['rok_narozeni']) && $udaje['rok_narozeni'] == $j) ? 'selected="selected"' : '').'>'.$j.'</option>';
		    }
		?>
	    </select>
	</div>
    </div>

    <div class="col-lg-4">
	<div class="form-group"> 
    <label>Pohlaví</label>

	    <select name="pohlavi" class="form-control required placeholder">
		<option value="" selected disabled>Pohlaví</option>
		<option value="M" <?php echo ((isset($udaje['pohlavi']) && $udaje['pohlavi'] == 'M') ? ('selected="selected"') : ('')) ?>>Muž</option>
		<option value="Z" <?php echo ((isset($udaje['pohlavi']) && $udaje['pohlavi'] == 'Z') ? ('selected="selected"') : ('')) ?>>Žena</option>
	    </select>
	</div>
    </div>
    
   


<!--    <div class="col-lg-4">
	<div class="form-group"> 
    <label>Tričko, +400Kč, nepovinné</label>

	    <select name="tricko" class="form-control placeholder  required">
		<option value="" selected>Tričko</option> 
                <option value="bez">Bez trička</option>-->

		<?php	
        /*

		    foreach($tricka as $key => $val){
			echo '<option value="'.$val.'"'.((isset($udaje['tricko']) && $udaje['tricko'] == $val) ? 'selected="selected"' : '').'>'.$val.'</option>';
		    }*/
		?>
	<!--  </select>
	</div>
    </div>-->
</div>


<div class="form-group"> 
<label>Stát</label>

    <select name="stat" class="form-control required placeholder">
        <option value="" selected disabled>Stát</option>
        <?php
            foreach($this->seznam_statu as $key => $val){
                echo '<option value="'.$key.'"'.((isset($udaje['stat']) && $udaje['stat'] == $key) ? 'selected="selected"' : '').'>'.$val.'</option>';
            }
        ?>
    </select>
</div>


<div class="form-group">
<label>Email</label>

    <input  type="email" name="mail" class="required form-control" placeholder="E-mail" value="<?php echo (isset($udaje['mail'])) ? ($udaje['mail']) : ('') ?>" />
</div>

<div class="form-group"> 
<label>Telefon</label>

    <input type="tel" name="telefon_1" class="form-control required" placeholder="Telefon" value="<?php echo (isset($udaje['telefon_1'])) ? ($udaje['telefon_1']) : ('') ?>" />
</div>

<div class="form-group"> 
<label>Alternativní telefon</label>

    <input type="tel" name="telefon_2" class="form-control required" placeholder="Telefon alternativní (třeba pro případ zranění)" value="<?php echo (isset($udaje['telefon_2'])) ? ($udaje['telefon_2']) : ('') ?>" />
</div>
<!--
<div class="form-group">
    <input  type="text" name="dalsi_udaje_1" class="form-control" placeholder="Slevový kód" value="<?php echo (isset($udaje['dalsi_udaje_1'])) ? ($udaje['dalsi_udaje_1']) : ('') ?>" />
</div>-->
 
<div class="checkbox">
    <label>
      <!--  <input type="checkbox" name="prohlaseni_zavodnika" class="required" /> Souhlasím s poskytnutím osobních údajů včetně dalších podmínek uvedených v předpisu závodu Novojičínský půlmaraton viz <a target="_blank" href="https://www.novojicinskypulmaraton.cz/propozice"><b>propozice</b></a><br /><br />-->
        <input type="checkbox" name="prohlaseni_zavodnika" class="required" /> Souhlasím s poskytnutím osobních údajů.<br /><br />
    </label>
</div>

<div class="form-group"> 
<textarea placeholder="Vzkaz pořadateli, máte-li nějaký" class="form-control" name="vzkaz" cols="40" rows="5"><?php echo (isset($udaje['vzkaz'])) ? ($udaje['vzkaz']) : ('') ?></textarea>
</div>
<div class="form-group"> 
    <button type="submit" class="form-control btn btn-primary">Zkontrolovat údaje</button>
</div>


