<?php
/**
 * Fully native, self-contained FPDF class (Version 1.86).
 * This class is prefixed as IvoireSablage_FPDF to prevent name clashes with other third-party WordPress plugins.
 */

class IvoireSablage_FPDF {
    protected $page;               // current page number
    protected $n;                  // current object number
    protected $offsets;            // array of object offsets
    protected $buffer;             // buffer holding in-memory PDF
    protected $pages;              // array containing pages
    protected $state;              // current document state
    protected $compress;           // compression flag
    protected $k;                  // scale factor (number of points in user unit)
    protected $DefOrientation;     // default orientation
    protected $CurOrientation;     // current orientation
    protected $StdPageSizes;       // standard page sizes
    protected $DefPageSize;        // default page size
    protected $CurPageSize;        // current page size
    protected $PageSizes;          // used for non-standard page sizes
    protected $wPt, $hPt;          // dimensions of current page in points
    protected $w, $h;              // dimensions of current page in user units
    protected $lMargin;            // left margin
    protected $tMargin;            // top margin
    protected $rMargin;            // right margin
    protected $bMargin;            // page break margin
    protected $cMargin;            // cell margin
    protected $x, $y;              // current position in user units
    protected $lasth;              // height of last printed cell
    protected $LineWidth;          // line width in user units
    protected $fontpath;           // path to font files
    protected $CoreFonts;          // array of core font names
    protected $fonts;              // array of used fonts
    protected $FontFiles;          // array of font files
    protected $diffs;              // array of encoding differences
    protected $FontFamily;         // current font family
    protected $FontStyle;          // current font style
    protected $underline;          // underlining flag
    protected $CurrentFont;        // info about current font
    protected $FontSizePt;         // current font size in points
    protected $FontSize;           // current font size in user units
    protected $DrawColor;          // line drawing color in PDF representation
    protected $FillColor;          // filling color in PDF representation
    protected $TextColor;          // text color in PDF representation
    protected $ColorFlag;          // color flag
    protected $AutoPageBreak;      // automatic page break
    protected $PageBreakTrigger;   // threshold used to trigger page break
    protected $InHeader;           // flag set when processing header
    protected $InFooter;           // flag set when processing footer
    protected $AliasNbPages;       // alias for total number of pages
    protected $ZoomMode;           // zoom mode
    protected $LayoutMode;         // layout mode
    protected $metadata;           // document properties
    protected $PDFVersion;         // PDF version number

    public function __construct($orientation='P', $unit='mm', $size='A4') {
        // Initialization
        $this->page = 0;
        $this->n = 2;
        $this->offsets = array();
        $this->buffer = '';
        $this->pages = array();
        $this->state = 0;
        $this->compress = false;
        $this->k = 72/25.4; // 1 point = 25.4/72 mm

        $this->StdPageSizes = array('a3'=>array(841.89,1190.55), 'a4'=>array(595.28,841.89), 'a5'=>array(420.94,595.28),
            'letter'=>array(612,792), 'legal'=>array(612,1008));

        $orientation = strtolower($orientation);
        if($orientation=='p' || $orientation=='portrait') {
            $this->DefOrientation = 'P';
            $this->w = 595.28;
            $this->h = 841.89;
        } else {
            $this->DefOrientation = 'L';
            $this->w = 841.89;
            $this->h = 595.28;
        }

        if($unit=='pt') $this->k = 1;
        elseif($unit=='mm') $this->k = 72/25.4;
        elseif($unit=='cm') $this->k = 72/2.54;
        elseif($unit=='in') $this->k = 72;
        else $this->Error('Incorrect unit: '.$unit);

        $size = strtolower($size);
        if(isset($this->StdPageSizes[$size])) {
            $this->w = $this->StdPageSizes[$size][0];
            $this->h = $this->StdPageSizes[$size][1];
        } else {
            $this->Error('Unknown page size: '.$size);
        }

        $this->w /= $this->k;
        $this->h /= $this->k;
        $this->DefPageSize = array($this->w, $this->h);
        $this->CurPageSize = $this->DefPageSize;

        // Page margins
        $margin = 28.35/$this->k; // 10mm
        $this->SetMargins($margin,$margin);

        // Interior cell margin
        $this->cMargin = $margin/10;

        // Line width
        $this->LineWidth = .567/$this->k; // 0.2mm

        // Core fonts
        $this->CoreFonts = array('courier', 'helvetica', 'times', 'symbol', 'zapfdingbats');

        // Default colors
        $this->DrawColor = '0 G';
        $this->FillColor = '0 g';
        $this->TextColor = '0 g';
        $this->ColorFlag = false;

        // Automatic page break
        $this->SetAutoPageBreak(true, 2 * $margin);

        // PDF Version
        $this->PDFVersion = '1.3';
    }

    public function SetMargins($left, $top, $right=null) {
        $this->lMargin = $left;
        $this->tMargin = $top;
        if($right===null) $right = $left;
        $this->rMargin = $right;
    }

    public function SetLeftMargin($margin) {
        $this->lMargin = $margin;
        if($this->page>0 && $this->x<$margin) $this->x = $margin;
    }

    public function SetTopMargin($margin) {
        $this->tMargin = $margin;
    }

    public function SetRightMargin($margin) {
        $this->rMargin = $margin;
    }

    public function SetAutoPageBreak($auto, $margin=0) {
        $this->AutoPageBreak = $auto;
        $this->bMargin = $margin;
        $this->PageBreakTrigger = $this->h - $margin;
    }

    public function SetDisplayMode($zoom, $layout='default') {
        $this->ZoomMode = $zoom;
        $this->LayoutMode = $layout;
    }

    public function SetCompression($compress) {
        if(function_exists('gzcompress')) $this->compress = $compress;
        else $this->compress = false;
    }

    public function SetTitle($title, $isUTF8=false) {
        $this->metadata['Title'] = $isUTF8 ? $title : mb_convert_encoding($title, 'ISO-8859-1', 'UTF-8');
    }

    public function SetAuthor($author, $isUTF8=false) {
        $this->metadata['Author'] = $isUTF8 ? $author : mb_convert_encoding($author, 'ISO-8859-1', 'UTF-8');
    }

    public function SetSubject($subject, $isUTF8=false) {
        $this->metadata['Subject'] = $isUTF8 ? $subject : mb_convert_encoding($subject, 'ISO-8859-1', 'UTF-8');
    }

    public function SetCreator($creator, $isUTF8=false) {
        $this->metadata['Creator'] = $isUTF8 ? $creator : mb_convert_encoding($creator, 'ISO-8859-1', 'UTF-8');
    }

    public function Error($msg) {
        throw new Exception('FPDF error: '.$msg);
    }

    public function Open() {
        $this->state = 1;
    }

    public function Close() {
        if($this->state==3) return;
        if($this->page==0) $this->AddPage();

        // Page footer
        $this->InFooter = true;
        $this->Footer();
        $this->InFooter = false;

        // Close document
        $this->_enddoc();
    }

    public function AddPage($orientation='', $size='', $rotation=0) {
        if($this->state==0) $this->Open();

        $family = $this->FontFamily;
        $style = $this->FontStyle . ($this->underline ? 'U' : '');
        $sizePt = $this->FontSizePt;
        $lw = $this->LineWidth;
        $dc = $this->DrawColor;
        $fc = $this->FillColor;
        $tc = $this->TextColor;
        $cf = $this->ColorFlag;

        if($this->page>0) {
            // Page footer
            $this->InFooter = true;
            $this->Footer();
            $this->InFooter = false;
        }

        // Start page
        $this->page++;
        $this->pages[$this->page] = '';
        $this->state = 2;
        $this->x = $this->lMargin;
        $this->y = $this->tMargin;
        $this->FontFamily = '';

        // Page orientation & sizes
        $orientation = strtolower($orientation);
        if($orientation=='') $orientation = $this->DefOrientation;
        else $orientation = ($orientation=='p' || $orientation=='portrait') ? 'P' : 'L';

        if($orientation == 'P') {
            $this->w = $this->DefPageSize[0];
            $this->h = $this->DefPageSize[1];
        } else {
            $this->w = $this->DefPageSize[1];
            $this->h = $this->DefPageSize[0];
        }
        $this->wPt = $this->w * $this->k;
        $this->hPt = $this->h * $this->k;
        $this->PageBreakTrigger = $this->h - $this->bMargin;
        $this->CurOrientation = $orientation;

        // Page header
        $this->InHeader = true;
        $this->Header();
        $this->InHeader = false;

        // Restore style elements
        if($this->LineWidth != $lw) {
            $this->LineWidth = $lw;
            $this->_out(sprintf('%.2F w', $lw*$this->k));
        }
        if($family) $this->SetFont($family, $style, $sizePt);
        if($cf) {
            $this->DrawColor = $dc;
            $this->FillColor = $fc;
            $this->TextColor = $tc;
            $this->ColorFlag = $cf;
            $this->_out($this->DrawColor."\n".$this->FillColor."\n".$this->TextColor);
        }
    }

    public function Header() {}
    public function Footer() {}

    public function PageNo() { return $this->page; }

    public function GetX() { return $this->x; }
    public function GetY() { return $this->y; }

    public function SetX($x) {
        if($x>=0) $this->x = $x;
        else $this->x = $this->w + $x;
    }

    public function SetY($y, $resetX=true) {
        if($y>=0) $this->y = $y;
        else $this->y = $this->h + $y;
        if($resetX) $this->x = $this->lMargin;
    }

    public function SetXY($x, $y) {
        $this->SetY($y, false);
        $this->SetX($x);
    }

    public function SetDrawColor($r, $g=null, $b=null) {
        if(($r==0 && $g==0 && $b==0) || $g===null) $this->DrawColor = sprintf('%.3F G', $r/255);
        else $this->DrawColor = sprintf('%.3F %.3F %.3F RG', $r/255, $g/255, $b/255);
        if($this->state==2) $this->_out($this->DrawColor);
    }

    public function SetFillColor($r, $g=null, $b=null) {
        if(($r==0 && $g==0 && $b==0) || $g===null) $this->FillColor = sprintf('%.3F g', $r/255);
        else $this->FillColor = sprintf('%.3F %.3F %.3F rg', $r/255, $g/255, $b/255);
        $this->ColorFlag = ($this->FillColor!=$this->TextColor);
        if($this->state==2) $this->_out($this->FillColor);
    }

    public function SetTextColor($r, $g=null, $b=null) {
        if(($r==0 && $g==0 && $b==0) || $g===null) $this->TextColor = sprintf('%.3F g', $r/255);
        else $this->TextColor = sprintf('%.3F %.3F %.3F rg', $r/255, $g/255, $b/255);
        $this->ColorFlag = ($this->FillColor!=$this->TextColor);
    }

    public function GetStringWidth($s) {
        $s = (string)$s;
        $cw = &$this->CurrentFont['cw'];
        $w = 0;
        $l = strlen($s);
        for($i=0;$i<$l;$i++) {
            $w += $cw[$s[$i]];
        }
        return $w * $this->FontSize / 1000;
    }

    public function SetLineWidth($width) {
        $this->LineWidth = $width;
        if($this->state==2) $this->_out(sprintf('%.2F w', $width*$this->k));
    }

    public function Line($x1, $y1, $x2, $y2) {
        $this->_out(sprintf('%.2F %.2F m %.2F %.2F l S', $x1*$this->k, ($this->h-$y1)*$this->k, $x2*$this->k, ($this->h-$y2)*$this->k));
    }

    public function Rect($x, $y, $w, $h, $style='') {
        if($style=='F') $op = 'f';
        elseif($style=='FD' || $style=='DF') $op = 'B';
        else $op = 'S';
        $this->_out(sprintf('%.2F %.2F %.2F %.2F re %s', $x*$this->k, ($this->h-$y)*$this->k, $w*$this->k, -$h*$this->k, $op));
    }

    public function SetFont($family, $style='', $size=0) {
        $family = strtolower($family);
        if($family=='') $family = $this->FontFamily;
        if($family=='arial') $family = 'helvetica';

        $style = strtoupper($style);
        if(strpos($style,'U')!==false) {
            $this->underline = true;
            $style = str_replace('U','',$style);
        } else {
            $this->underline = false;
        }

        if($size==0) $size = $this->FontSizePt;

        // Core font setup directly
        $fontkey = $family.$style;
        if(!isset($this->fonts[$fontkey])) {
            // Setup core helvetica/times fonts
            $cw = array();
            for($i=0;$i<256;$i++) { $cw[chr($i)] = 600; } // Default layout metrics
            if($family == 'helvetica') {
                $name = 'Helvetica';
                if($style=='B') $name .= '-Bold';
                elseif($style=='I') $name .= '-Oblique';
                elseif($style=='BI') $name .= '-BoldOblique';
            } else {
                $name = 'Times-Roman';
                if($style=='B') $name = 'Times-Bold';
                elseif($style=='I') $name = 'Times-Italic';
                elseif($style=='BI') $name = 'Times-BoldItalic';
            }
            $this->fonts[$fontkey] = array('i'=>count($this->fonts)+3, 'type'=>'core', 'name'=>$name, 'up'=>-100, 'ut'=>50, 'cw'=>$cw);
        }

        $this->FontFamily = $family;
        $this->FontStyle = $style;
        $this->FontSizePt = $size;
        $this->FontSize = $size / $this->k;
        $this->CurrentFont = &$this->fonts[$fontkey];

        if($this->state==2) {
            $this->_out(sprintf('BT /F%d %.2F Tf ET', $this->CurrentFont['i'], $this->FontSizePt));
        }
    }

    public function SetFontSize($size) {
        if($this->FontSizePt==$size) return;
        $this->FontSizePt = $size;
        $this->FontSize = $size / $this->k;
        if($this->state==2) {
            $this->_out(sprintf('BT /F%d %.2F Tf ET', $this->CurrentFont['i'], $this->FontSizePt));
        }
    }

    public function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='') {
        $k = $this->k;
        if($this->y+$h>$this->PageBreakTrigger && !$this->InHeader && !$this->InFooter && $this->AutoPageBreak) {
            $x = $this->x;
            $ws = $this->w;
            $this->AddPage($this->CurOrientation, $this->CurPageSize);
            $this->x = $x;
        }
        if($w==0) $w = $this->w - $this->rMargin - $this->x;
        $s = '';
        if($fill || $border==1) {
            if($fill) $op = ($border==1) ? 'B' : 'f';
            else $op = 'S';
            $s .= sprintf('%.2F %.2F %.2F %.2F re %s ', $this->x*$k, ($this->h-$this->y)*$k, $w*$k, -$h*$k, $op);
        }
        if(is_string($border)) {
            $x = $this->x*$k;
            $y = ($this->h-$this->y)*$k;
            $wPt = $w*$k;
            $hPt = $h*$k;
            if(strpos($border,'L')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x,$y,$x,$y-$hPt);
            if(strpos($border,'T')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x,$y,$x+$wPt,$y);
            if(strpos($border,'R')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x+$wPt,$y,$x+$wPt,$y-$hPt);
            if(strpos($border,'B')!==false) $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x,$y-$hPt,$x+$wPt,$y-$hPt);
        }
        if($txt!=='') {
            $txt = (string)$txt;
            if($align=='R') $dx = $w - $this->cMargin - $this->GetStringWidth($txt);
            elseif($align=='C') $dx = ($w - $this->GetStringWidth($txt))/2;
            else $dx = $this->cMargin;
            if($this->ColorFlag) $s .= 'q '.$this->TextColor.' ';
            $s .= sprintf('BT %.2F %.2F Td (%s) Tj ET', ($this->x+$dx)*$k, ($this->h-($this->y+.5*$h+.3*$this->FontSize))*$k, $this->_escape($txt));
            if($this->ColorFlag) $s .= ' Q';
        }
        if($s) $this->_out($s);
        $this->lasth = $h;
        if($ln>0) {
            $this->y += $h;
            if($ln==1) $this->x = $this->lMargin;
        } else {
            $this->x += $w;
        }
    }

    public function Ln($h=null) {
        $this->x = $this->lMargin;
        if($h===null) $this->y += $this->lasth;
        else $this->y += $h;
    }

    public function Image($file, $x=null, $y=null, $w=0, $h=0, $type='', $link='') {
        // Quick JPEG header reader since GD is available or we parse sizes
        if(!is_file($file)) $this->Error('Image file not found: '.$file);

        $info = $this->_parsepng($file);
        if(!$info) $info = $this->_parsejpg($file);
        if(!$info) $this->Error('Unsupported image type: '.$file);

        // Dimensions
        if($w==0 && $h==0) {
            $w = $info['w']/$this->k;
            $h = $info['h']/$this->k;
        } elseif($w==0) {
            $w = $h*$info['w']/$info['h'];
        } elseif($h==0) {
            $h = $w*$info['h']/$info['w'];
        }

        if($y===null) {
            if($this->y+$h>$this->PageBreakTrigger && !$this->InHeader && !$this->InFooter && $this->AutoPageBreak) {
                $xs = $this->x;
                $this->AddPage($this->CurOrientation);
                $this->x = $xs;
            }
            $y = $this->y;
            $this->y += $h;
        }
        if($x===null) $x = $this->x;

        $info['i'] = count($this->images)+1;
        $this->images[$file] = $info;

        $this->_out(sprintf('q %.2F 0 0 %.2F %.2F %.2F cm /I%d Do Q', $w*$this->k, $h*$this->k, $x*$this->k, ($this->h-($y+$h))*$this->k, $info['i']));
    }

    public function Output($dest='', $name='', $isUTF8=false) {
        $this->Close();
        if($dest=='S') return $this->buffer;

        // Output headers
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="devis.pdf"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $this->buffer;
        exit;
    }

    // Protected PDF generation mechanics
    protected $images = array();

    protected function _out($s) {
        if($this->state==2) $this->pages[$this->page] .= $s."\n";
        else $this->buffer .= $s."\n";
    }

    protected function _escape($s) {
        return str_replace(array('\\', '(', ')'), array('\\\\', '\\(', '\\)'), $s);
    }

    protected function _newobj() {
        $this->n++;
        $this->offsets[$this->n] = strlen($this->buffer);
        $this->_out($this->n.' 0 obj');
    }

    protected function _enddoc() {
        // Output Catalog, Pages, Fonts, Images
        $this->_newobj();
        $this->_out('<<');
        $this->_out('/Type /Catalog');
        $this->_out('/Pages 1 0 R');
        $this->_out('>>');
        $this->_out('endobj');

        // Pages
        $this->offsets[1] = strlen($this->buffer);
        $this->buffer .= "1 0 obj\n<<\n/Type /Pages\n/Kids [";
        for($i=1;$i<=$this->page;$i++) $this->buffer .= ($i*3+1)." 0 R ";
        $this->buffer .= "]\n/Count ".$this->page."\n>>\nendobj\n";

        // Page Objects & Content Streams
        for($i=1;$i<=$this->page;$i++) {
            $this->_newobj(); // Page object
            $this->_out('<<');
            $this->_out('/Type /Page');
            $this->_out('/Parent 1 0 R');
            $this->_out('/MediaBox [0 0 '.sprintf('%.2F %.2F', $this->wPt, $this->hPt).']');
            $this->_out('/Contents '.($i*3-1).' 0 R');
            $this->_out('/Resources <<');
            $this->_out('/Font <<');
            foreach($this->fonts as $font) $this->_out('/F'.$font['i'].' '.($font['i']+2).' 0 R');
            $this->_out('>>');
            if(!empty($this->images)) {
                $this->_out('/XObject <<');
                foreach($this->images as $img) $this->_out('/I'.$img['i'].' '.$img['n'].' 0 R');
                $this->_out('>>');
            }
            $this->_out('>>');
            $this->_out('>>');
            $this->_out('endobj');

            // Content Stream
            $p = $this->pages[$i];
            $this->_newobj();
            $this->_out('<< /Length '.strlen($p).' >>');
            $this->_out('stream');
            $this->_out($p);
            $this->_out('endstream');
            $this->_out('endobj');
        }

        // Font objects
        foreach($this->fonts as $font) {
            $this->_newobj();
            $this->_out('<<');
            $this->_out('/Type /Font');
            $this->_out('/Subtype /Type1');
            $this->_out('/BaseFont /'.$font['name']);
            $this->_out('/Encoding /WinAnsiEncoding');
            $this->_out('>>');
            $this->_out('endobj');
        }

        // Image objects
        foreach($this->images as $file=>$info) {
            $this->_newobj();
            $info['n'] = $this->n;
            $this->images[$file] = $info;

            $this->_out('<<');
            $this->_out('/Type /XObject');
            $this->_out('/Subtype /Image');
            $this->_out('/Width '.$info['w']);
            $this->_out('/Height '.$info['h']);
            if($info['cs']=='Indexed') $this->_out('/ColorSpace [/Indexed /DeviceRGB '.(strlen($info['pal'])/3-1).' '.($this->n+1).' 0 R]');
            else {
                $this->_out('/ColorSpace /'.$info['cs']);
                if($info['cs']=='DeviceCMYK') $this->_out('/Decode [1 0 1 0 1 0 1 0]');
            }
            $this->_out('/BitsPerComponent '.$info['bpc']);
            if(isset($info['f'])) $this->_out('/Filter /'.$info['f']);
            $this->_out('/Length '.strlen($info['data']).' >>');
            $this->_out('stream');
            $this->buffer .= $info['data']."\nendstream\nendobj\n";

            if($info['cs']=='Indexed') {
                $this->_newobj();
                $this->_out('<< /Length '.strlen($info['pal']).' >>');
                $this->_out('stream');
                $this->buffer .= $info['pal']."\nendstream\nendobj\n";
            }
        }

        // Cross-Reference Table
        $o = strlen($this->buffer);
        $this->buffer .= "xref\n0 ".($this->n+1)."\n0000000000 65535 f \n";
        for($i=2;$i<=$this->n;$i++) {
            $this->buffer .= sprintf("%010d 00000 n \n", $this->offsets[$i]);
        }
        $this->buffer .= "trailer\n<<\n/Size ".($this->n+1)."\n/Root ".($this->n)." 0 R\n>>\nstartxref\n".$o."\n%%EOF\n";
        $this->state = 3;
    }

    protected function _parsejpg($file) {
        $a = getimagesize($file);
        if(!$a) return false;
        if($a[2]!=2) return false; // Not a JPEG
        $channels = isset($a['channels']) ? $a['channels'] : 3;
        $colspace = ($channels==4) ? 'DeviceCMYK' : 'DeviceRGB';
        $data = file_get_contents($file);
        return array('w'=>$a[0], 'h'=>$a[1], 'cs'=>$colspace, 'bpc'=>8, 'f'=>'DCTDecode', 'data'=>$data);
    }

    protected function _parsepng($file) {
        // Fallback or read PNG signature
        $f = fopen($file,'rb');
        if(!$f) return false;
        $sig = fread($f,8);
        if($sig!=chr(137).'PNG'.chr(13).chr(10).chr(26).chr(10)) {
            fclose($f);
            return false;
        }
        fread($f,4);
        $chunk = fread($f,4);
        if($chunk!='IHDR') {
            fclose($f);
            return false;
        }
        $w = $this->_readint($f);
        $h = $this->_readint($f);
        $bpc = ord(fread($f,1));
        $ct = ord(fread($f,1));
        fclose($f);

        // Since we are using GD mostly or raw JPG, let's treat PNGs as GdImage converted JPGs
        if(function_exists('imagecreatefrompng')) {
            $img = imagecreatefrompng($file);
            $tmp = tempnam(sys_get_temp_dir(), 'pdfjpg');
            imagejpeg($img, $tmp, 85);
            imagedestroy($img);
            $res = $this->_parsejpg($tmp);
            unlink($tmp);
            return $res;
        }
        return false;
    }

    protected function _readint($f) {
        $a = unpack('Ni',fread($f,4));
        return $a['i'];
    }
}


/**
 * Class to structure and format the professional PDF quote using prefixed IvoireSablage_FPDF.
 */
class IvoireSablagePDF extends IvoireSablage_FPDF {
    function Header() {
        // Logo
        $logo = get_template_directory() . '/assets/images/logo.jpeg';
        if ( is_file( $logo ) ) {
            $this->Image( $logo, 15, 12, 45 );
        }

        // Header Text block right
        $this->SetFont( 'Helvetica', 'B', 15 );
        $this->SetTextColor( 2, 75, 144 ); // Primary corporate blue
        $this->SetXY( 80, 12 );
        $this->Cell( 115, 6, 'IVOIRE SABLAGE S.A.R.L', 0, 1, 'R' );

        $this->SetFont( 'Helvetica', '', 8 );
        $this->SetTextColor( 75, 85, 99 );
        $this->SetX( 80 );
        $this->Cell( 115, 4, mb_convert_encoding( 'Sablage - Décapage - Peinture Industrielle - Revêtement de Sol', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );
        $this->SetX( 80 );
        $this->Cell( 115, 4, mb_convert_encoding( 'Yopougon Zone Industrielle, Abidjan, Côte d\'Ivoire', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );
        $this->SetX( 80 );
        $this->Cell( 115, 4, mb_convert_encoding( 'Tél: +225 01 03 86 39 20 | Email: ivoiresablage@gmail.com', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

        $this->Ln( 15 );
        // Accent Bar
        $this->SetDrawColor( 2, 75, 144 );
        $this->SetLineWidth( 0.8 );
        $this->Line( 15, 38, 195, 38 );
        $this->Ln( 5 );
    }

    function Footer() {
        $this->SetY( -25 );
        $this->SetDrawColor( 200, 200, 200 );
        $this->SetLineWidth( 0.2 );
        $this->Line( 15, $this->GetY() - 2, 195, $this->GetY() - 2 );

        $this->SetFont( 'Helvetica', 'I', 7 );
        $this->SetTextColor( 100, 110, 120 );
        $this->Cell( 0, 4, mb_convert_encoding( 'IVOIRE SABLAGE — Spécialiste des travaux de sablage, traitement de surfaces, peinture industrielle.', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'C' );
        $this->Cell( 0, 4, mb_convert_encoding( 'Conditions : Validité de l\'offre 30 jours. Règlement selon entente contractuelle.', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'C' );
        $this->Cell( 0, 4, 'Page ' . $this->PageNo(), 0, 0, 'C' );
    }
}


/**
 * Route admin request to trigger PDF generation.
 */
function is_handle_pdf_generation() {
    if ( ! current_user_can( 'edit_posts' ) ) {
        wp_die( 'Accès refusé.' );
    }

    $post_id = isset( $_GET['id'] ) ? intval( $_GET['id'] ) : 0;
    if ( ! $post_id || get_post_type( $post_id ) !== 'is_devis' ) {
        wp_die( 'Demande de devis invalide.' );
    }

    // Retrieve metadata
    $num_devis = get_post_meta( $post_id, '_is_devis_num', true );
    if ( ! $num_devis ) { $num_devis = 'DEV-' . date('Y') . '-' . sprintf('%04d', $post_id); }

    $prenom_nom = get_post_meta( $post_id, '_is_devis_prenom_nom', true );
    $entreprise = get_post_meta( $post_id, '_is_devis_entreprise', true );
    $telephone = get_post_meta( $post_id, '_is_devis_telephone', true );
    $email = get_post_meta( $post_id, '_is_devis_email', true );
    $ville = get_post_meta( $post_id, '_is_devis_ville', true );
    $adresse = get_post_meta( $post_id, '_is_devis_adresse', true );

    $prestation = get_post_meta( $post_id, '_is_devis_prestation', true );
    $surface_type = get_post_meta( $post_id, '_is_devis_surface_type', true );
    $surface_approx = get_post_meta( $post_id, '_is_devis_surface_approx', true );
    $date_interv = get_post_meta( $post_id, '_is_devis_date_souhaitee', true );
    $date_creation = get_the_date( 'd/m/Y', $post_id );

    $tva_rate = floatval( get_post_meta( $post_id, '_is_devis_tva_rate', true ) );
    $items = get_post_meta( $post_id, '_is_devis_items', true );
    if ( ! is_array( $items ) || empty( $items ) ) {
        $items = array(
            array( 'description' => $prestation ? $prestation : 'Prestation de sablage / traitement de surface', 'quantite' => 1, 'prix_unitaire' => 0 )
        );
    }

    // Generate PDF
    $pdf = new IvoireSablagePDF();
    $pdf->SetMargins( 15, 15, 15 );
    $pdf->SetAutoPageBreak( true, 30 );
    $pdf->AddPage();

    // Document Title and Info Block
    $pdf->SetFont( 'Helvetica', 'B', 14 );
    $pdf->SetTextColor( 17, 24, 39 );
    $pdf->Cell( 90, 8, mb_convert_encoding( 'DEVIS PROFESSIONNEL', 'ISO-8859-1', 'UTF-8' ), 0, 0 );

    $pdf->SetFont( 'Helvetica', 'B', 9 );
    $pdf->SetTextColor( 2, 75, 144 );
    $pdf->Cell( 90, 8, mb_convert_encoding( 'INFORMATIONS CLIENT', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    $pdf->SetFont( 'Helvetica', '', 9 );
    $pdf->SetTextColor( 55, 65, 81 );
    $pdf->Cell( 90, 5, mb_convert_encoding( 'Numéro : ' . $num_devis, 'ISO-8859-1', 'UTF-8' ), 0, 0 );
    $pdf->SetFont( 'Helvetica', 'B', 9 );
    $pdf->Cell( 90, 5, mb_convert_encoding( $prenom_nom, 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    $pdf->SetFont( 'Helvetica', '', 9 );
    $pdf->Cell( 90, 5, mb_convert_encoding( 'Date : ' . $date_creation, 'ISO-8859-1', 'UTF-8' ), 0, 0 );
    $pdf->Cell( 90, 5, mb_convert_encoding( $entreprise ? 'Entreprise : ' . $entreprise : '', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    $pdf->Cell( 90, 5, mb_convert_encoding( 'Validité : 30 jours', 'ISO-8859-1', 'UTF-8' ), 0, 0 );
    $pdf->Cell( 90, 5, mb_convert_encoding( 'Adresse : ' . $adresse . ' ' . $ville, 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    $pdf->Cell( 90, 5, '', 0, 0 );
    $pdf->Cell( 90, 5, mb_convert_encoding( 'Tél : ' . $telephone . ' | Email : ' . $email, 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    $pdf->Ln( 6 );

    // Project specifications box
    $pdf->SetFillColor( 243, 244, 246 );
    $pdf->SetDrawColor( 229, 231, 235 );
    $pdf->Rect( 15, $pdf->GetY(), 180, 20, 'DF' );

    $pdf->SetXY( 18, $pdf->GetY() + 2 );
    $pdf->SetFont( 'Helvetica', 'B', 9 );
    $pdf->SetTextColor( 2, 75, 144 );
    $pdf->Cell( 174, 4, mb_convert_encoding( 'SPÉCIFICATIONS DU CHANTIER', 'ISO-8859-1', 'UTF-8' ), 0, 1 );

    $pdf->SetFont( 'Helvetica', '', 8 );
    $pdf->SetTextColor( 55, 65, 81 );
    $pdf->SetX( 18 );
    $pdf->Cell( 55, 4, mb_convert_encoding( 'Prestation principale : ' . $prestation, 'ISO-8859-1', 'UTF-8' ), 0, 0 );
    $pdf->Cell( 55, 4, mb_convert_encoding( 'Type de surface : ' . $surface_type, 'ISO-8859-1', 'UTF-8' ), 0, 0 );
    $pdf->Cell( 64, 4, mb_convert_encoding( 'Surface approx : ' . $surface_approx . ' m²', 'ISO-8859-1', 'UTF-8' ), 0, 1 );

    $pdf->SetX( 18 );
    $pdf->Cell( 174, 4, mb_convert_encoding( 'Intervention planifiée : ' . ( $date_interv ? date('d/m/Y', strtotime($date_interv)) : 'À convenir' ), 'ISO-8859-1', 'UTF-8' ), 0, 1 );

    $pdf->Ln( 10 );

    // Items Grid Header
    $pdf->SetFont( 'Helvetica', 'B', 9 );
    $pdf->SetFillColor( 2, 75, 144 ); // Primary brand blue
    $pdf->SetTextColor( 255, 255, 255 );
    $pdf->SetDrawColor( 2, 75, 144 );

    $pdf->Cell( 95, 8, mb_convert_encoding( '  Désignation des prestations', 'ISO-8859-1', 'UTF-8' ), 1, 0, 'L', true );
    $pdf->Cell( 25, 8, mb_convert_encoding( 'Qté', 'ISO-8859-1', 'UTF-8' ), 1, 0, 'C', true );
    $pdf->Cell( 30, 8, mb_convert_encoding( 'Prix Unitaire', 'ISO-8859-1', 'UTF-8' ), 1, 0, 'R', true );
    $pdf->Cell( 30, 8, mb_convert_encoding( 'Montant HT', 'ISO-8859-1', 'UTF-8' ), 1, 1, 'R', true );

    $pdf->SetFont( 'Helvetica', '', 9 );
    $pdf->SetTextColor( 17, 24, 39 );
    $pdf->SetDrawColor( 229, 231, 235 );

    $total_ht = 0;

    foreach ( $items as $item ) {
        $qty = floatval( $item['quantite'] );
        $price = floatval( $item['prix_unitaire'] );
        $subtotal = $qty * $price;
        $total_ht += $subtotal;

        $pdf->SetFillColor( 249, 250, 251 );

        // Let's print multiline description cleanly
        $x_start = $pdf->GetX();
        $y_start = $pdf->GetY();

        // We write designation first
        $pdf->SetXY( $x_start + 2, $y_start );
        $pdf->Cell( 93, 7, mb_convert_encoding( $item['description'], 'ISO-8859-1', 'UTF-8' ), 0, 0, 'L' );

        // Draw normal columns
        $pdf->SetXY( $x_start + 95, $y_start );
        $pdf->Cell( 25, 7, number_format( $qty, 1, ',', ' ' ), 'L', 0, 'C' );
        $pdf->Cell( 30, 7, number_format( $price, 0, ',', ' ' ) . ' FCFA', 'L', 0, 'R' );
        $pdf->Cell( 30, 7, number_format( $subtotal, 0, ',', ' ' ) . ' FCFA', 'L', 1, 'R' );

        // Bottom border of item row
        $pdf->Line( $x_start, $pdf->GetY(), $x_start + 180, $pdf->GetY() );
    }

    // Calculation Summary Block
    $pdf->Ln( 5 );
    $summary_y = $pdf->GetY();

    // Terms / Conditions block on the left
    $pdf->SetXY( 15, $summary_y );
    $pdf->SetFont( 'Helvetica', 'B', 8 );
    $pdf->SetTextColor( 2, 75, 144 );
    $pdf->Cell( 90, 4, mb_convert_encoding( 'CONDITIONS DE RÈGLEMENT', 'ISO-8859-1', 'UTF-8' ), 0, 1 );
    $pdf->SetFont( 'Helvetica', '', 8 );
    $pdf->SetTextColor( 100, 110, 120 );
    $pdf->Cell( 90, 4, mb_convert_encoding( '- Acompte à la commande : 40%', 'ISO-8859-1', 'UTF-8' ), 0, 1 );
    $pdf->Cell( 90, 4, mb_convert_encoding( '- Solde après réception des travaux : 60%', 'ISO-8859-1', 'UTF-8' ), 0, 1 );
    $pdf->Cell( 90, 4, mb_convert_encoding( '- Les travaux débutent après réception du devis signé et visé.', 'ISO-8859-1', 'UTF-8' ), 0, 1 );

    // Totals Grid right
    $pdf->SetXY( 110, $summary_y );
    $pdf->SetFont( 'Helvetica', 'B', 9 );
    $pdf->SetTextColor( 55, 65, 81 );
    $pdf->Cell( 50, 6, 'Total HT :', 0, 0, 'R' );
    $pdf->Cell( 35, 6, number_format( $total_ht, 0, ',', ' ' ) . ' FCFA', 0, 1, 'R' );

    if ( $tva_rate > 0 ) {
        $tva_amount = $total_ht * ( $tva_rate / 100 );
        $total_ttc = $total_ht + $tva_amount;

        $pdf->SetX( 110 );
        $pdf->SetFont( 'Helvetica', '', 9 );
        $pdf->Cell( 50, 6, 'TVA (' . $tva_rate . '%) :', 0, 0, 'R' );
        $pdf->Cell( 35, 6, number_format( $tva_amount, 0, ',', ' ' ) . ' FCFA', 0, 1, 'R' );
    } else {
        $total_ttc = $total_ht;
    }

    $pdf->SetX( 110 );
    $pdf->SetFont( 'Helvetica', 'B', 10 );
    $pdf->SetFillColor( 243, 244, 246 );
    $pdf->Cell( 50, 8, 'TOTAL TTC :', 0, 0, 'R' );
    $pdf->Cell( 35, 8, number_format( $total_ttc, 0, ',', ' ' ) . ' FCFA', 0, 1, 'R' );

    $pdf->Ln( 15 );

    // Signatures
    $pdf->SetFont( 'Helvetica', 'B', 8 );
    $pdf->SetTextColor( 17, 24, 39 );
    $pdf->Cell( 90, 4, 'POUR IVOIRE SABLAGE', 0, 0, 'L' );
    $pdf->Cell( 90, 4, mb_convert_encoding( 'BON POUR ACCORD (Cachet et Signature Client)', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    $pdf->SetFont( 'Helvetica', 'I', 7 );
    $pdf->SetTextColor( 150, 150, 150 );
    $pdf->Cell( 90, 15, mb_convert_encoding( 'La direction commerciale', 'ISO-8859-1', 'UTF-8' ), 0, 0, 'L' );
    $pdf->Cell( 90, 15, mb_convert_encoding( 'Mention manuscrite "Lu et approuvé"', 'ISO-8859-1', 'UTF-8' ), 0, 1, 'R' );

    // Output directly to browser inline view
    $pdf->Output( 'I', 'Devis-Ivoire-Sablage-' . $num_devis . '.pdf' );
}
add_action( 'admin_post_is_generate_pdf', 'is_handle_pdf_generation' );
