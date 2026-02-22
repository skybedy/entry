

<?php 
    if(Session::get('race_id') == true ){
	$race_id = Session::get('race_id');
    }
    else{
	 header('Location: '.URL.'prihlaska/vybrat-zavod');
    }
    (Session::get('udaje') == true) ? ($udaje = unserialize(Session::get('udaje'))) : ($udaje = false);
    
    if(isset($this->xhrFinish)){
	echo $this->xhrFinish; 
    }
 ?> 



<div class="container">
    <div class="row">
	<div class="clearfix">
	    <div class="col-lg-12">
		<div class="panel panel-default contact">
		    <div class="panel-body padding-bottom-none">
			<!-- musí se vždy ve formuláři nastavit ručně id etapy -->
   



			<?php if($race_id == 600) : ?> 
			     <div id="prihlasovaci_formular_enduro_wrapper">
				<?php if($race_id == 6){ ?>
					<p>Registrace prostřednictvím Internetu již byla ukončena. Na závody nicméně bude možné přihlásit se i v den závodu přímo na místě.</p>     
				<?php 
					}
                    else{
                ?>
                              
                <form id="overeni_udaju_enduro">
				    <div class="form-group">
					 <input type="text" name="race_number" class="form-control" placeholder="Zadejte své startovní číslo" />
				    </div>
				    <div class="form-group">
					 <input type="mail" name="mail" class="form-control" placeholder="Zadejte váš E-mail" />
				    </div>
				    <div class="form-group"> 
					<button type="submit" id="overeni_udaju_enduro_button" class="form-control btn btn-primary">Odeslat</button>
				    </div>
				</form>
                    <p>V případě, že se vám nedaří přihlásit, napište na <a href="mailto:info@timechip.cz">info@timechip.cz</a>, nebo zavolejte na 776131313</a><p>
                        <?php } ?>
                            
                            </div>  
			
                         <?php else: //vše ostatní ?>
			    <h5><strong>Přihlašovací formulář</strong></h5>
			   <!--  <p style="text-align:right"><i>Položky označené hvězdičkou jsou povinné</i></p>
			    formulář pro vše krom endura -->
			    <form action="<?php echo URL;?>prihlaska/xhrOvereni" id="prihlasovaci_formular"  method="post">
			    <?php
					switch($race_id){
                    			case 2:  //perun
							require 'forms/perun_24.php';				    	
						break;
						case 1:  
							require 'forms/konec_prihlasek.php';				    	
						break;
						case 3:  
							require 'forms/konec_prihlasek.php';				    	
						break;
						case 6:  
							require 'forms/konec_prihlasek.php';			    	
						break;
						

						



						case 4: //dobrá
							if(Session::get('poradi_podzavodu'))
							{
								 $poradi_podzavodu = Session::get('poradi_podzavodu'); 
							}
							else{ 
								$poradi_podzavodu = false; 
							}	

					?>		
								
							
								
						 <div class="form-group"> 
						 <select class="form-control" id="vyber_zavodu" onchange="window.location = 'prihlaska/poradi-podzavodu/'+this.options[this.selectedIndex].value+'';" name="vyber_zavodu">	  
								<option value="">Vyberte, který ze závodů chcete absolvovat</option> 
								<option value="1" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 1) ? ('selected="selected"') : ('')) ?> >Závody mládeže do 15 let včetně</option> 
						    		<option value="2" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 2) ? ('selected="selected"') : ('')) ?> >Běh pro zdraví od 16 let včetně</option> 
						    		<option value="3" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 2) ? ('selected="selected"') : ('')) ?> >Hlavní závod od 18 let včetně</option> 
							</select>
						</div> 
						
						<?php 
						   	if($poradi_podzavodu == 1)
						   	{
								require 'forms/dobra_zaci.php';
						   	}
							elseif($poradi_podzavodu == 2)
							{ 
								require 'forms/dobra_beh_pro_zdravi.php';
						   	} 
							elseif($poradi_podzavodu == 3)
							{ 
								require 'forms/dobra_dospeli.php';
							} 


						break; //konec ENDUROCC 



						case 30: 
							if(Session::get('poradi_podzavodu'))
							{
								 $poradi_podzavodu = Session::get('poradi_podzavodu'); 
							}
							else{ 
								$poradi_podzavodu = false; 
							}	

					?>		
								
							
								
						 <div class="form-group"> 
						 <select class="form-control" id="vyber_zavodu" onchange="window.location = 'prihlaska/poradi-podzavodu/'+this.options[this.selectedIndex].value+'';" name="vyber_zavodu">	  
								<option value="">Vyberte, který ze závodů chcete absolvovat</option> 
								<option value="1" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 1) ? ('selected="selected"') : ('')) ?> >Jednotlivci</option> 
						    		<option value="2" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 2) ? ('selected="selected"') : ('')) ?> >Štafety</option> 
							</select>
						</div> 
						
						<?php 
						   if($poradi_podzavodu == 1)
						   {
							require 'forms/nj_pulmaraton.php';	
						   }
							elseif($poradi_podzavodu == 2){ 
								require 'forms/nj_pulmaraton_stafety.php';
						   } 
						break; //konec nj pulmaraton
					

							


						case 1000000: 
							if(Session::get('poradi_podzavodu'))
							{
								 $poradi_podzavodu = Session::get('poradi_podzavodu'); 
							}
							else{ 
								$poradi_podzavodu = false; 
							}	
					?>		
					<div class="form-group"> 
						<select class="form-control" id="vyber_zavodu" onchange="window.location = 'prihlaska/poradi-podzavodu/'+this.options[this.selectedIndex].value+'';" name="vyber_zavodu">	  
							<option value="">Vyberte, který ze závodů chcete absolvovat</option> 
							<option value="1" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 1) ? ('selected="selected"') : ('')) ?> >Hobby</option> 
						    	<option value="2" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 2) ? ('selected="selected"') : ('')) ?> >Sport</option> 
							<option value="3" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 3) ? ('selected="selected"') : ('')) ?> >Dětské závody</option> 
							<option value="4" <?php echo ((isset($poradi_podzavodu) && $poradi_podzavodu == 4) ? ('selected="selected"') : ('')) ?> >Štafety</option> 							

						</select>
					</div> 
						
						<?php 
						   if($poradi_podzavodu < 4)
						   {
							require 'forms/priborsky_beh.php';	
						   }
							else
							{ 
								require 'forms/priborsky_beh_stafety.php';
						   } 
						break; //konec nj pulmaraton
							
















					case 1000; //sikland winter race
						if(Session::get('pocet_clenu')){
							$pocet_clenu = Session::get('pocet_clenu');
						}
						else{
							$pocet_clenu = false;
						}
				?>
					<h4><strong>Počet členů týmu</strong></h4>
					<div class="form-group">
					    <select class="form-control" id="vyber_zavodu" onchange="window.location = 'prihlaska/pocet-clenu/'+this.options[this.selectedIndex].value+'';" name="vyber_zavodu">	  
						<option value="">Zadejte počet členů týmu</option>
                                                <?php
                                                    $str = "";
                                                    $max_pocet_clenu = 5;
                                                    for($i = 1;$i <= $max_pocet_clenu;$i++){
                                                        $selected = "";
                                                        if($i == $pocet_clenu) $selected = ' selected="selected" ';
                                                        $str .= '<option value="'.$i.'"'.$selected.'>'.$i.'</option>';
                                                    }
                                                    echo $str;
                                                ?>
                                                
					    </select>
					</div>

				<?php
                                    if($pocet_clenu){
                                        require 'forms/ctyrkolky_sikl.php';
                                    }
                                    break; //konec 

                                    default:
					require 'forms/default.php';
				    }
				?>
			    </form>
			
			<?php endif; // konec formů ?> 
		    </div>
		</div>
	    </div>
	</div>
    </div>
</div>
<!-- tady jsou tyhle scripty záměrně.. pokud byly v hlavičce jako ostatní, Handlebars řvaly na stránkách, na kterých nebyly šablony --> 
<script type="text/javascript" src="<?php echo URL ?>views/prihlaska/js/handlebars.js"></script>
<script type="text/javascript" src="<?php echo URL ?>views/prihlaska/js/enduro.js"></script>  