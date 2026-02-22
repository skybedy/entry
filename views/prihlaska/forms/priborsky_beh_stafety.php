<?php
    $pocet_clenu = 4;
    $typ_prihlasky = 2;
    $id_meny = 1;
    $tricka = Array();
    $tricka['M-S'] = 'Pánské S';
    $tricka['M-M'] = 'Pánské M';
    $tricka['M-L'] = 'Pánské L';
    $tricka['M-XL'] = 'Pánské XL';
    $tricka['M-XXL'] = 'Pánské XXL';
    $tricka['Z-S'] = 'Dámské S';
    $tricka['Z-M'] = 'Dámské M';
    $tricka['Z-L'] = 'Dámské L';
    $tricka['Z-XL'] = 'Dámské XL';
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
<input type="hidden" name="id_meny" value="<?php echo $id_meny ?>" />
<input type="hidden" name="typ_prihlasky" value="<?php echo $typ_prihlasky ?>" />
<input type="hidden" name="poradi_podzavodu" value="<?php echo Session::get('poradi_podzavodu') ?>" />
<input type="hidden" name="zaplaceno" value="nezaplaceno" />
<input type="hidden" name="pocet_clenu" value="<?php echo $pocet_clenu ?>" />

<h4>Tým</h4>

<div class="form-group">
    <input name="nazev_tymu" class="form-control required" placeholder="Název štafety" value="<?php echo (isset($udaje['nazev_tymu'])) ? ($udaje['nazev_tymu']) : ('') ?>" />
</div>

<div class="form-group">
    <input name="mail_tym" class="form-control required email" placeholder="E-mail" value="<?php echo (isset($udaje['mail_tym']) ? $udaje['mail_tym'] : '') ?>" />
</div>

<div class="row">
    <div class="col-lg-4">
	<div class="form-group"> 
	    <select name="id_kategorie" class="form-control required placeholder">
		<option value="" selected disabled>Výběr kategorie</option>
		    <?php
			if($this->vyber_kategorii){
			    foreach($this->vyber_kategorii as $val){
				echo '<option value="'.$val['id_kategorie'].'"'.((isset($udaje['id_kategorie']) && $udaje['id_kategorie'] == $val['id_kategorie']) ? ' selected="selected"' : '').'>'.$val['nazev_k'].'</option>';
			    }
			}
		    ?>
	    </select>
	</div>
    </div>
</div>



    
    
    <?php
    $str = '';
    for($i=1;$i<=$pocet_clenu;$i++){
	$str .= '<h4>Zavodnik '.$i.'</h4>';
	$str .= '<div class="form-group">';
	$str .= '<input name="jmeno_1_'.$i.'" class="form-control required" placeholder="Jméno" value="'.(isset($udaje['jmeno_1_'.$i]) ? $udaje['jmeno_1_'.$i] : '').'" />';
	$str .= '</div>';
	$str .= '<div class="form-group">';
	$str .= '<input name="prijmeni_1_'.$i.'" class="form-control required" placeholder="Příjmení" value="'.(isset($udaje['prijmeni_1_'.$i]) ? $udaje['prijmeni_1_'.$i] : '').'" />';
	$str .= '</div>';
	
        $str .= '<div class="row">';
        $str .= '<div class="col-lg-4">';
	$str .= '<div class="form-group">';
	$str .= '<select name="rok_narozeni_'.$i.'" class="form-control required placeholder">';  
	$str .=	 '<option value="">Rok narození</option>';  
	for($k=1925;$k<=2023;$k++){
	    $str .= '<option value="'.$k.'" '.((isset($udaje['rok_narozeni_'.$i]) && $udaje['rok_narozeni_'.$i] == $k) ? 'selected="selected"' : '').'>'.$k.'</option>';
	}
	$str .= '</select>';
	$str .= '</div></div>';
	$str .= '<div class="col-lg-4">';
	$str .= '<div class="form-group">';
	$str .= '<select name="pohlavi_'.$i.'" class="form-control required placeholder">';  
	$str .=	 '<option value="">Pohlaví</option>';  
	$str .=  '<option value="M"'.((isset($udaje['pohlavi_'.$i]) && $udaje['pohlavi_'.$i] == 'M') ? ' selected="selected"' : '').'>Muž</option>';  
	$str .=  '<option value="Z"'.((isset($udaje['pohlavi_'.$i]) && $udaje['pohlavi_'.$i] == 'Z') ? ' selected="selected"' : '').'>Žena</option>';  
	$str .= '</select>';
	$str .= '</div></div>';
        
//        $str .= '<div class="col-lg-4">';
	
  //      $str .= '<div class="form-group">';
    //    $str .= '<select name="tricko_'.$i.'" class="form-control placeholder  required"><option value="" selected>Tričko</option><option value="bez">Bez trička</option>';

      //  foreach($tricka as $key => $val){
        //    $str .= '<option value="'.$val.'"'.((isset($udaje['tricko_'.$i]) && $udaje['tricko_'.$i] == $val) ? 'selected="selected"' : '').'>'.$val.'</option>';
        //}
        //$str .= '</select>';
        //$str .= '</div>'; 
        //$str .=  '</div>';

        $str .= '</div>';
	
	$str .= '<div class="form-group">';
	$str .= '<select name="stat_'.$i.'" class="form-control required placeholder">';
	$str .= '<option value="">Stát</option>';
	foreach($this->seznam_statu as $key => $val){
	    $str .= '<option value="'.$key.'"'.((isset($udaje['stat_'.$i]) && $udaje['stat_'.$i] == $key) ? 'selected="selected"' : '').'>'.$val.'</option>';
	}
	$str .= '</select>';
	$str .= '</div>';

        
        
        $str .= '<div class="form-group">';
	$str .= '<input name="mail_'.$i.'" class="form-control required email" placeholder="E-mail" value="'.(isset($udaje['mail_'.$i]) ? $udaje['mail_'.$i] : '').'" />';
	$str .= '</div>';
	$str .= '<div class="form-group">';
	$str .= '<input name="telefon_1_'.$i.'" class="form-control required" placeholder="Telefon" value="'.(isset($udaje['telefon_1_'.$i]) ? $udaje['telefon_1_'.$i] : '').'" />';
	$str .= '</div>';
	$str .= '<br />';


    }
    echo $str
?>
    <div class="form-group"> 
    <textarea placeholder="Vzkaz pořadateli, máte-li nějaký" class="form-control" name="vzkaz" cols="40" rows="5"><?php echo (isset($udaje['vzkaz'])) ? ($udaje['vzkaz']) : ('') ?></textarea>
    </div>
    <div class="form-group"> 
	<button type="submit" class="form-control btn btn-primary">Zkontrolovat údaje</button>
    </div>

    

