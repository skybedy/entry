<?php
class Auth{
	
    public function __construct(){
        $log = false;
        $pas = false;
        $id_zavodu = Session::get('race_id');
        switch($id_zavodu){
            case 10000:
                $log = 'priborsky_beh';
                $pas = 'KoRce4kjq';
            break;
            case 2:
                $log = 'perun';
                $pas = 'k45qvL3kqKa23';
            break;
            case 1:
                $log = 'beh_na_radhost';
                $pas = 'KlWqvLKj54Lk';
            break;
            case 9000:
                $log = 'z3_triatlon';
                $pas = 'Lk4nherTPo';
            break;
            case 3:
                $log = 'novojicinsky_pulmaraton';
                $pas = 'behajicidroni2023';
            break;
            case 6: // biatlonubri
                $log = 'biatlon_zubri';
                $pas = '5mqU2LLqOujQ4';
            break;
            case 4: // Doberska 5
                $log = 'doberska_5';
                $pas = 'Kj54Rtwe54';
            break;
            case 7000: // certak triatlon
                $log = 'dari';
                $pas = 'KoJhtPo754';
            break;
            case 1900: // hradek triatlon
                $log = 'triatlon_hradek';
                $pas = 'LkoU54KjeI';
            break;
            

        }

        $log1 = 'timechip';
        $pas1 = '2004timechip2020';

        if(!isset($_SERVER['PHP_AUTH_USER'])){
            header('WWW-Authenticate: Basic realm="TimeChip - administrace prihlasek"');
            header('HTTP/1.0 401 Unauthorized');
            exit;
        }
        else{
            if($_SERVER['PHP_AUTH_USER'] != ($log) || $_SERVER['PHP_AUTH_PW'] != ($pas)){
               if($_SERVER['PHP_AUTH_USER'] != ($log1) || $_SERVER['PHP_AUTH_PW'] != ($pas1)){  
                    Header("HTTP/1.1 401 Unauthorized");
                    Header("WWW-Authenticate: Basic realm=\"TimeChip - administrace prihlasek\"");
                    die("Bylo zadano spatne jmeno nebo heslo a tak to zkuste znovu, nebo nas kontaktujte na timechip@timechip.cz");
               }
            }
        }
   }
}	

