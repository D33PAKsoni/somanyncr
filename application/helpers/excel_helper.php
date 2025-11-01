<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require_once APPPATH . '/libraries/excel/Phpexcel/Bootstrap.php';

/**
     * Return Download the Excel File
     * @param excel Date Colum Name And Also File name
     * ---------------------------
     * @return: {array} data
     */
    function download($subscribers,$colum,$file_name){
        $CI=& get_instance();
        // echo"<pre>";print_r($subscribers);die;
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->getProperties()->setCreator('DEV')
            ->setLastModifiedBy('GTS')
            ->setTitle('Phpecxel Excel')
            ->setSubject('integrate codeigniter with PhpExcel')
            ->setDescription('this is Working FIle ');
            $col = 0;
            foreach($colum as $key=>$colum_) {
                $spreadsheet->getActiveSheet()->setCellValueByColumnAndRow($col, 1, $colum_);
                $col++;
            }
        $row = 2;
        foreach($subscribers as $row_data ){
            $col = 0;
            foreach($row_data as $key=>$value) {
                $spreadsheet->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
                $col++;
            }
            $row++;
        }


        // Rename worksheet
        $spreadsheet->getActiveSheet()->setTitle('Users Information');

        // set right to left direction
        //		$spreadsheet->getActiveSheet()->setRightToLeft(true);

        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $spreadsheet->setActiveSheetIndex(0);

        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$file_name.'.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Excel2007');
        $writer->save('php://output');
        exit;
    } 

    function download_2($subscribers,$colum,$file_name,$subscribers_2=[],$colum_2=[]){
        $CI=& get_instance();
        // echo"<pre>";print_r($subscribers);die;
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $spreadsheet->getProperties()->setCreator('DEV')
            ->setLastModifiedBy('GTS')
            ->setTitle('Phpecxel Excel')
            ->setSubject('integrate codeigniter with PhpExcel')
            ->setDescription('this is Working FIle ');
            $col = 0;
            foreach($colum as $key=>$colum_) {
                $spreadsheet->getActiveSheet()->setCellValueByColumnAndRow($col, 1, $colum_);
                $col++;
            }
        $row = 2;
        foreach($subscribers as $row_data ){
            $col = 0;
            foreach($row_data as $key=>$value) {
                $spreadsheet->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
                $col++;
            }
            $row++;
        }
        $col = 0;
        $row++;
        foreach($colum_2 as $key=>$colum_) {
            $spreadsheet->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $colum_);
            $col++;
        }

        foreach($subscribers_2 as $row_data ){
            $col = 0;
            $row++;
            foreach($row_data as $key=>$value) {
                $spreadsheet->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
                $col++;
            }
            
        }

        // Rename worksheet
        $spreadsheet->getActiveSheet()->setTitle('Users Information');

        // set right to left direction
        //		$spreadsheet->getActiveSheet()->setRightToLeft(true);

        // Set active sheet index to the first sheet, so Excel opens this as the first sheet
        $spreadsheet->setActiveSheetIndex(0);

        // Redirect output to a client’s web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$file_name.'.xlsx"');
        header('Cache-Control: max-age=0');
        // If you're serving to IE 9, then the following may be needed
        header('Cache-Control: max-age=1');
        // If you're serving to IE over SSL, then the following may be needed
        header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
        header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
        header('Pragma: public'); // HTTP/1.0
        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Excel2007');
        $writer->save('php://output');
        exit;
    }    