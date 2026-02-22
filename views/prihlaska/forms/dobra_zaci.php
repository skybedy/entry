<?php
    $id_meny = 1;
    
    $typ_prihlasky = 1;

    $poradi_podzavodu = 1;

?>

<input type="hidden" name="typ_prihlasky" value="<?php echo $typ_prihlasky ?>" />
<input type="hidden" name="id_meny" value="<?php echo $id_meny ?>" />
<input type="hidden" name="zaplaceno" value="nezaplaceno" />
<input type="hidden" name="poradi_podzavodu" value="<?php echo $poradi_podzavodu ?>" />
<input type="hidden" name="tricko" value="bez" />

<div class="form-group">
    <label>Jméno *</label>
    <input type="text" name="jmeno_1" class="form-control required" placeholder="Jméno" value="<?php echo (isset($udaje['jmeno_1'])) ? ($udaje['jmeno_1']) : ('') ?>" />
</div>

<div class="form-group">
      <label>Příjmení *</label>
      <input  type="text" name="prijmeni_1" class="form-control required" placeholder="Příjmení" value="<?php echo (isset($udaje['prijmeni_1'])) ? ($udaje['prijmeni_1']) : ('') ?>" />
</div>

<div class="form-group">
      <label>Tým/Oddíl/Místo bydliště *</label>
      <input  type="text" name="prislusnost" class="form-control required" placeholder="Oddíl nebo místo bydliště" value="<?php echo (isset($udaje['prislusnost'])) ? ($udaje['prislusnost']) : ('') ?>" />
</div>


<div class="form-group"> 
      <label>Ročník *</label>
      <select name="rok_narozeni" class="form-control required placeholder">
      <option value="" selected disabled>Rok narození</option>
      <?php
            for($j=2010;$j<=2024;$j++){
                  echo '<option value="'.$j.'" '.((isset($udaje['rok_narozeni']) && $udaje['rok_narozeni'] == $j) ? 'selected="selected"' : '').'>'.$j.'</option>';
            }
      ?>
      </select>
</div>

<div class="form-group"> 
      <label>Školní stupeň *</label>
      <select name="dalsi_udaje_1" class="form-control required placeholder">
      <option value="" selected disabled>Vyberte, do které třídy vaše dítě chodí</option>
      <option value="0">Předškolní</option>
      <?php
            for($j=1;$j<=9;$j++){
                  echo '<option value="'.$j.'" '.((isset($udaje['dalsi_udaje_1']) && $udaje['dalsi_udaje_1'] == $j) ? 'selected="selected"' : '').'>'.$j.'</option>';
            }
      ?>
      </select>
</div>


<div class="form-group"> 
      <label>Pohlaví *</label>
      <select name="pohlavi" class="form-control required placeholder">
            <option value="" selected disabled>Pohlaví</option>
            <option value="M" <?php echo ((isset($udaje['pohlavi']) && $udaje['pohlavi'] == 'M') ? ('selected="selected"') : ('')) ?>>Muž</option>
            <option value="Z" <?php echo ((isset($udaje['pohlavi']) && $udaje['pohlavi'] == 'Z') ? ('selected="selected"') : ('')) ?>>Žena</option>
      </select>
</div>


<div class="form-group"> 
      <label>Stát *</label>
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
      <label>Email *</label>
      <input  type="email" name="mail" class="required form-control" placeholder="E-mail" value="<?php echo (isset($udaje['mail'])) ? ($udaje['mail']) : ('') ?>" />
</div>

<div class="form-group"> 
      <label>Telefon *</label>
      <input type="tel" name="telefon_1" class="form-control required" placeholder="Telefon" value="<?php echo (isset($udaje['telefon_1'])) ? ($udaje['telefon_1']) : ('') ?>" />
</div>

<div class="form-group"> 
      <label>Alternativní telefon</label>
      <input type="tel" name="telefon_2" class="form-control required" placeholder="Alternativní telefon (třeba pro případ zranění)" value="<?php echo (isset($udaje['telefon_2'])) ? ($udaje['telefon_2']) : ('') ?>" />
</div>
 
<div class="checkbox">
    <label>
        <input type="checkbox" name="prohlaseni_zavodnika" class="required" /> Souhlasím s poskytnutím osobních údajů pro potřeby této registrace *<br /><br />
    </label>
</div>

<div class="form-group"> 
      <textarea placeholder="Vzkaz pořadateli, máte-li nějaký" class="form-control" name="vzkaz" cols="40" rows="5"><?php echo (isset($udaje['vzkaz'])) ? ($udaje['vzkaz']) : ('') ?></textarea>
</div>
<div class="form-group"> 
    <button type="submit" class="form-control btn btn-primary">Zkontrolovat údaje</button>
</div>
<hr>



