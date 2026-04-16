<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkryptPHP
    </title>
</head>
<body> 
    <?php
    function zad1(){
    $lista_plików=scandir("dane");
    array_splice($lista_plików,0,2);
    $tab_liczb=array_fill(0,24,0);
    for ($i=0; $i < sizeof($lista_plików); $i++) { 
        $file = fopen("dane/".$lista_plików[$i],"r");
        
            while (($s = fgets($file)) !== FALSE)
                {
                
                $s = trim($s);
                
                    
                        $tab_godz=explode(":",explode(";",explode(" ",$s)[1])[0])[0];
                        $tab_godz=(int)$tab_godz;
                        $tab_liczb[$tab_godz]++;
                        
                    
                }
    fclose($file);
    }
    for ($i=0; $i < 24; $i++) { 
        echo $i,"-",$i+1," ",$tab_liczb[$i],"<br>";
    }
    }
    function test() {
    $files = scandir("dane");
    array_splice($files, 0, 2);

    foreach ($files as $file) {
        $lines = file("dane/" . $file, FILE_IGNORE_NEW_LINES);
        echo $file;
        foreach ($lines as $lindex => $line) {
            echo $line .$lindex. "<br>";
        }
    }
}
    
    function zad2(){
    $files = scandir("dane");//tablica z plikami
    array_splice($files, 0, 2);//delete . 
    foreach ($files as $file) {//osoby
        $lines = file("dane/" . $file, FILE_IGNORE_NEW_LINES);
        $miasta_rozladunek=array();
        $miasta_zal=array();
        array_pop($lines);
        foreach ($lines as $linie_id => $line) {
            $parts = explode(";", $line);
            $miasto = $parts[1];
            $ilosc = (int)$parts[2];
            if($lines[$linie_id+1]!=""&&!isset($lines[$linie_id+1]))
                {
                    $parts_1 = explode(";", $lines[$linie_id+1]);
                    $miasto_zal = $parts_1[1];
                }
            else
                {
                    $miasto_zal = "Bydgoszcz";
                }
            
                    
                
            if (!isset($miasta_rozladunek[$miasto])) {
                $miasta_rozladunek[$miasto] = 0;
            }
            $miasta_rozladunek[$miasto] += $ilosc;

            if (!isset($miasta_zal[$miasto])) {
                $miasta_zal[$miasto] = 0;
            }
}
            
            $miasta_zal[$miasto] += $ilosc;
        }
            
        foreach ($miasta_zal as $miasto => $liczba ) {
            echo $miasto." ".$liczba."<br>";
        }
        foreach ($miasta_rozladunek as $miasto => $liczba ) {
            echo $miasto." ".$liczba."<br>";
        }
        }
function zad3() {
            $files = scandir("dane");//tablica z plikami
            array_splice($files, 0, 2);//delete . 
            $tab=array();
    foreach ($files as $file) {//osoby
        $licznik=0;
        $lines = file("dane/".$file, FILE_IGNORE_NEW_LINES);
        $odl = file("odleglosci.txt", FILE_IGNORE_NEW_LINES);
        
        $speed=0;
        array_pop($lines);
        array_pop($lines);
        $lista=array();
        $lista_odl=array();
        if(sizeof($lines)%2!=0)
        {
            array_pop($lines);
        }
                
        for ($i=0; $i < sizeof($lines)-1; $i++) { 
        
            $tekst=explode(";",$lines[$i]);
            $miasto=$tekst[1];
            $godzina=explode(" ",$tekst[0])[1];
            $tekst_2=explode(";",$lines[$i+1]);
            $miasto_2=$tekst_2[1];
            $godzina_2=explode(" ",$tekst_2[0])[1];
            $data1 = new DateTime($godzina);
            $data2 = new DateTime($godzina_2);
            $diff = $data1->diff($data2);
            $diff=$diff->h;
            $lista[$i]=[[$miasto,$miasto_2],$diff];
                }
                  
            for ($l=0; $l < sizeof($odl); $l++) { 
                $od =explode(";",$odl[$l])[0];
                $do =explode(";",$odl[$l])[1];
                $ile=explode(";",$odl[$l])[2];
                $lista_odl[$l]=[[$od,$do],$ile];
            }

            for ($v=0; $v < sizeof($lista); $v++) { 
                $element=$lista[$v];
                for ($h=0; $h < sizeof($lista_odl); $h++) { 
                    $ele=$lista_odl[$h];
                   if($element[0]==$ele[0])
                    {
                        if($element[1]==0)
                        {
                            $lista[$v][1]=0;
                        }
                        else
                            {
                                $licznik+=1;
                                //$lista[$v][1]=$ele[1]/$element[1];
                                $speed+=$ele[1]/$element[1];
                            }
                        
                    }
                }
            }
            $speed=$speed/$licznik;
            array_push($tab,[$file,$speed]);
            }
            
            
            foreach ($tab as  $value) {
                echo print_r($value)."<br>";
            }
           
    }

zad3();

        
              
                
        
    
    ?>
</body>
</html>