<?php
function tdc_layout_pdf(array $lines,array $settings):string{
 require_once __DIR__.'/../vendor/autoload.php';
 $text=static fn($s)=>iconv('UTF-8','Windows-1252//TRANSLIT',(string)$s)?:'';$font=$settings['invoice_font']??'Helvetica';if($font==='Times-Roman')$font='Times';if(!in_array($font,['Helvetica','Times','Courier'],true))$font='Helvetica';
 $lime=[198,255,0];$ink=[17,17,17];$muted=[102,102,102];$soft=[238,238,238];
 $variables=['{{client_name}}'=>'Customer','{{amount_paid}}'=>'','{{order_id}}'=>'','{{invoice_date}}'=>gmdate('Y-m-d')];
 $fields=[];$title='';
 foreach($lines as $line){
  if(str_starts_with($line,'Billed to: '))$variables['{{client_name}}']=substr($line,11);
  if(str_starts_with($line,'Name: '))$variables['{{client_name}}']=substr($line,6);
  if(str_starts_with($line,'Amount: '))$variables['{{amount_paid}}']=substr($line,8);
  if(str_starts_with($line,'Order: #'))$variables['{{order_id}}']=substr($line,8);
  if(str_starts_with($line,'Date: '))$variables['{{invoice_date}}']=substr($line,6);
  $t=trim((string)$line);
  if(preg_match('/^(.*?):\s*(.*)$/',$t,$m))$fields[trim($m[1])]=trim($m[2]);
  elseif($t!==''&&$title==='')$title=$t;
 }
 if($title==='')$title='INVOICE';
 $billed=$variables['{{client_name}}']!=='Customer'?$variables['{{client_name}}']:'Customer';
 $email=$fields['Email']??'';
 $date=$fields['Date']??$variables['{{invoice_date}}']??'';
 $order=$fields['Order']??($variables['{{order_id}}']!==''?'#'.$variables['{{order_id}}']:'');
 $status=$fields['Order status']??$fields['Status']??'';
 $payment=$fields['Payment']??$fields['Payment method']??'';
 $service=$fields['Service']??'';$desc=$fields['Description']??'';
 $totalLabel='';$totalValue='';
 foreach($fields as $k=>$v){if(preg_match('/amount|earnings|total/i',$k)){$totalLabel=$k;$totalValue=$v;break;}}
 $invoiceNo=$variables['{{order_id}}']!==''?'INV-'.str_pad($variables['{{order_id}}'],6,'0',STR_PAD_LEFT):'TDC-INV';
 $skip=array_fill_keys(['Billed to','Name','Email','Date','Order','Order status','Status','Payment','Payment method','Service','Description'],true);
 if($totalLabel!=='')$skip[$totalLabel]=true;

 $pdf=new class extends FPDF{public array $tdcSettings=[];public string $tdcFont='Helvetica';function Header(){ $this->SetFillColor(0,0,0);$this->Rect(0,0,210,22,'F');$this->SetTextColor(198,255,0);$this->SetFont($this->tdcFont,'B',16);$this->SetXY(14,5);$this->Cell(120,10,$this->tdcSettings['brand'],0,0,'L');$this->SetFont($this->tdcFont,'B',22);$this->SetXY(90,3);$this->Cell(106,10,'INVOICE',0,0,'R');$this->SetFont($this->tdcFont,'',8);$this->SetXY(90,14);$this->Cell(106,4,'Code . Transform . Lead',0,0,'R');$this->SetY(27);$this->SetTextColor(17,17,17);$this->SetFont($this->tdcFont,'',11);}function Footer(){ $this->SetFillColor(10,10,10);$this->Rect(0,277,210,20,'F');$this->SetTextColor(198,255,0);$this->SetFont($this->tdcFont,'B',8);$this->SetXY(14,280);$this->Cell(182,4,'TikTok   Instagram   Facebook   YouTube',0,0,'C');$this->SetTextColor(170,170,170);$this->SetFont($this->tdcFont,'',7);$this->SetXY(14,285);$this->Cell(182,4,'tdctech.org  ·  TDC TECH®  ·  Founded by Topistar Di Congo',0,0,'C');$this->SetXY(14,290);$this->Cell(182,4,$this->tdcSettings['footer'].'  ·  Thank you for your business.  ·  Page '.$this->PageNo(),0,0,'C');}};
 $pdf->tdcSettings=['brand'=>$text(strtr($settings['invoice_header']??'TDC TECH®',$variables)),'footer'=>$text(strtr($settings['invoice_footer']??'TDC TECH | tdctech.org',$variables))];
 $pdf->tdcFont=$font;$pdf->SetMargins(14,27,14);$pdf->SetAutoPageBreak(true,24);$pdf->AddPage();

 // Meta
 $y=$pdf->GetY();
 $pdf->SetFont($font,'B',8);$pdf->SetTextColor(...$muted);$pdf->SetXY(14,$y);$pdf->Cell(90,5,$text('BILL TO'),0,1);
 $pdf->SetFont($font,'B',11);$pdf->SetTextColor(...$ink);$pdf->SetX(14);$pdf->Cell(90,7,$text($billed),0,1);
 if($email!==''){$pdf->SetFont($font,'',9);$pdf->SetTextColor(120,120,120);$pdf->SetX(14);$pdf->Cell(90,5,$text($email),0,1);}
 $pdf->SetFont($font,'B',8);$pdf->SetTextColor(...$muted);$pdf->SetXY(104,$y);$pdf->Cell(92,5,$text('INVOICE DETAILS'),0,1);
 $pdf->SetTextColor(...$ink);
 foreach([['Invoice #',$invoiceNo],['Date',$date],['Order ID',$order],['Status',$status],['Payment',$payment]] as $mi){if($mi[1]==='')continue;$pdf->SetX(104);$pdf->SetFont($font,'B',9);$pdf->Cell(26,5,$text($mi[0].':'),0,0,'L');$pdf->SetFont($font,'',9);$pdf->Cell(66,5,$text($mi[1]),0,1);}
 $pdf->Ln(6);

 // Items table
 $pdf->SetFont($font,'B',8);$pdf->SetTextColor(...$ink);$pdf->SetDrawColor(0,0,0);$pdf->SetLineWidth(0.4);
 $pdf->SetXY(14,$pdf->GetY());$pdf->Cell(120,7,$text('DESCRIPTION'),0,0,'L');$pdf->Cell(62,7,$text('AMOUNT'),0,1,'R');
 $pdf->Line(14,$pdf->GetY(),196,$pdf->GetY());
 $pdf->SetDrawColor(...$soft);$pdf->SetLineWidth(0.2);
 if($service!==''||$desc!==''||$totalValue!==''){
  $rowY=$pdf->GetY();
  $pdf->SetXY(14,$rowY);$pdf->SetFont($font,'B',11);$pdf->SetTextColor(...$ink);
  $pdf->Cell(120,7,$text($service!==''?$service:'Service'),0,0,'L');
  if($desc!==''){$pdf->SetFont($font,'',8);$pdf->SetTextColor(136,136,136);$pdf->SetXY(14,$rowY+7);$pdf->Cell(120,5,$text($desc),0,0,'L');}
  $pdf->SetFont($font,'B',11);$pdf->SetTextColor(...$ink);
  $pdf->SetXY(134,$rowY);$pdf->Cell(62,7,$text($totalValue!==''?$totalValue:''),0,0,'R');
  $pdf->SetY($desc!==''?$rowY+12:$rowY+7);
  $pdf->Line(14,$pdf->GetY(),196,$pdf->GetY());
 }
 foreach($lines as $line){
  $t=trim((string)$line);if($t===''||$t===$title)continue;
  if(!preg_match('/^(.*?):\s*(.*)$/',$t,$m))continue;
  $k=trim($m[1]);$v=trim($m[2]);if(isset($skip[$k]))continue;
  $rowY=$pdf->GetY();
  $pdf->SetXY(14,$rowY);$pdf->SetFont($font,'',9);$pdf->SetTextColor(...$muted);$pdf->Cell(120,8,$text($k),0,0,'L');
  $pdf->SetFont($font,'B',10);$pdf->SetTextColor(...$ink);$pdf->Cell(62,8,$text($v),0,1,'R');
  $pdf->Line(14,$pdf->GetY(),196,$pdf->GetY());
 }
 $pdf->SetLineWidth(0.4);$pdf->SetDrawColor(0,0,0);

 // Total
 if($totalValue!==''){
  $pdf->Ln(2);
  $pdf->SetFont($font,'B',11);$pdf->SetTextColor(...$muted);$pdf->SetX(14);$pdf->Cell(120,7,$text('Subtotal'),0,0,'L');$pdf->SetX(134);$pdf->Cell(62,7,$text($totalValue),0,1,'R');
  $pdf->SetFont($font,'B',15);$pdf->SetTextColor(...$ink);$pdf->SetX(14);$pdf->Cell(120,9,$text('TOTAL'),0,0,'L');$pdf->SetX(134);$pdf->Cell(62,9,$text($totalValue),0,0,'R');
  $pdf->Ln(13);
 }

 // QR section
 $temporary=[];$image=function(string $url)use(&$temporary){if(!preg_match('#^/uploads/content/[a-f0-9]+\.(png|jpg|webp|gif)$#',$url))return null;$path=__DIR__.'/../public'.$url;if(!is_file($path))return null;$info=getimagesize($path);if(!$info||$info[0]*$info[1]>25000000)return null;$source=imagecreatefromstring(file_get_contents($path));if(!$source)return null;$canvas=imagecreatetruecolor(imagesx($source),imagesy($source));imagefill($canvas,0,0,imagecolorallocate($canvas,255,255,255));imagecopy($canvas,$source,0,0,0,0,imagesx($source),imagesy($source));$file=tempnam(sys_get_temp_dir(),'tdc_pdf_');imagejpeg($canvas,$file,85);imagedestroy($canvas);imagedestroy($source);$temporary[]=$file;return $file;};
 try{
  if(($settings['invoice_qr']??'1')==='1'&&$pdf->GetY()<220){
   $boxY=$pdf->GetY()+2;
   $pdf->SetFillColor(250,250,250);$pdf->Rect(14,$boxY,182,32,'F');
   $url='https://tdctech.org'.($variables['{{order_id}}']?'/api/document.php?order='.rawurlencode($variables['{{order_id}}']):'/profile');
   $options=new \chillerlan\QRCode\QROptions(['outputType'=>\chillerlan\QRCode\QRCode::OUTPUT_IMAGE_PNG,'outputBase64'=>false,'scale'=>4]);
   $file=tempnam(sys_get_temp_dir(),'tdc_qr_');file_put_contents($file,(new \chillerlan\QRCode\QRCode($options))->render($url));$temporary[]=$file;
   $pdf->Image($file,22,$boxY+6,20,20,'PNG');
   $pdf->SetXY(52,$boxY+6);$pdf->SetFont($font,'B',11);$pdf->SetTextColor(...$ink);$pdf->Cell(130,6,$text('Scan QR Code'),0,1);
   $pdf->SetX(52);$pdf->SetFont($font,'',9);$pdf->SetTextColor(85,85,85);$pdf->Cell(130,5,$text('Scan to view full order details offline.'),0,1);
   $pdf->Ln(36);
  }

  // Approval (two blocks)
  $pdf->Ln(2);
  $pdf->SetDrawColor(...$soft);$pdf->Line(14,$pdf->GetY(),196,$pdf->GetY());$pdf->Ln(8);
  $pdf->SetFont($font,'B',8);$pdf->SetTextColor(...$muted);
  $pdf->SetX(14);$pdf->Cell(90,5,$text('APPROVED BY ADMIN'),0,0,'L');
  $pdf->SetX(104);$pdf->Cell(92,5,$text('CEO & FOUNDER'),0,1,'L');
  $pdf->Ln(12);
  $pdf->SetDrawColor(204,204,204);
  if(!empty($settings['invoice_signature'])&&($sig=$image($settings['invoice_signature']))){$pdf->Image($sig,14,$pdf->GetY()-4,45,16,'JPG');}
  else{$pdf->Line(14,$pdf->GetY(),94,$pdf->GetY());}
  $pdf->Line(104,$pdf->GetY(),196,$pdf->GetY());
  $pdf->Ln(2);
  $pdf->SetFont($font,'',9);$pdf->SetTextColor(...$ink);
  $pdf->SetX(14);$pdf->Cell(90,5,$text($settings['invoice_approved_by']??'Admin'),0,0,'L');
  $pdf->SetX(104);$pdf->Cell(92,5,$text('TOPISTAR DI CONGO'),0,1,'L');
  $pdf->SetFont($font,'',8);$pdf->SetTextColor(...$muted);
  $pdf->SetX(14);$pdf->Cell(90,5,$text('Date: ____________'),0,0,'L');
  $pdf->SetX(104);$pdf->Cell(92,5,$text('CEO & Founder · TDC TECH®'),0,1,'L');

  return $pdf->Output('S');
 }finally{foreach($temporary as $file)if(is_file($file))unlink($file);}
}
