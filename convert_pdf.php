<?php
function convertPdfToImages($pdfPath, $outputFolder, $fileId){

    if(!file_exists($outputFolder)){
        mkdir($outputFolder,0777,true);
    }

    $output = $outputFolder."/page_%03d.jpg";

    $cmd = "gs -dNOPAUSE -dBATCH -sDEVICE=jpeg -r150 ".
           "-sOutputFile=".$output." ".$pdfPath;

    exec($cmd);

}
?>