<?php

namespace Mpdf\Image;

use Mpdf\Mpdf;
use Mpdf\TestLogger;

class ImageLimitsTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private function render($html)
	{
		$mpdf = new Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);

		return $mpdf->Output('', 'S');
	}

	public function testBmpDimensionsMustMatchData()
	{
		$bmp = 'BM' . pack('VvvV', 62, 0, 0, 54) . pack('VVVvvVVVVVV', 40, 6000, 6000, 1, 24, 0, 0, 0, 0, 0, 0) . str_repeat("\0", 8);
		$file = sys_get_temp_dir() . '/mpdf-limits-' . getmypid() . '.bmp';
		file_put_contents($file, $bmp);

		$start = microtime(true);
		$pdf = $this->render('<img src="' . $file . '" />');
		unlink($file);

		$this->assertStringStartsWith('%PDF', $pdf);
		$this->assertLessThan(5, microtime(true) - $start);
	}

	public function testImagesAboveThePixelLimitAreNotDecoded()
	{
		$im = imagecreatetruecolor(20, 20);
		imagesavealpha($im, true);
		imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 60));
		ob_start();
		imagepng($im);
		$png = ob_get_clean();

		$logger = new TestLogger();
		$mpdf = new Mpdf(['maxImagePixels' => 399]);
		$mpdf->setLogger($logger);
		$mpdf->WriteHTML('<img src="data:image/png;base64,' . base64_encode($png) . '" />');

		$messages = implode("\n", array_map(function ($record) {
			return $record['message'];
		}, $logger->records));

		$this->assertStringContainsString('exceeds maxImagePixels', $messages);
	}

	public function testPngColourProfileDecompressionIsLimited()
	{
		if (!function_exists('deflate_init')) {
			$this->markTestSkipped('Incremental deflate is not available');
		}

		$deflate = deflate_init(ZLIB_ENCODING_DEFLATE);
		$profile = '';
		for ($i = 0; $i < 60; $i++) {
			$profile .= deflate_add($deflate, str_repeat("\0", 1000000), ZLIB_NO_FLUSH);
		}
		$profile .= deflate_add($deflate, '', ZLIB_FINISH);

		$chunk = function ($type, $data) {
			return pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
		};
		$png = "\x89PNG\r\n\x1a\n"
			. $chunk('IHDR', pack('NNCCCCC', 1, 1, 8, 2, 0, 0, 0))
			. $chunk('iCCP', "p\0\0" . $profile)
			. $chunk('IDAT', gzcompress("\0\0\0\0"))
			. $chunk('IEND', '');

		$before = memory_get_peak_usage();
		$pdf = $this->render('<img src="data:image/png;base64,' . base64_encode($png) . '" />');

		$this->assertStringStartsWith('%PDF', $pdf);
		$this->assertLessThan(40000000, memory_get_peak_usage() - $before);
	}

	public function testWmfObjectSlotsAreFoundInLinearTime()
	{
		$wmf = "\xD7\xCD\xC6\x9A" . str_repeat("\0", 36) . pack('Vvvv', 5, 0x020c, 100, 100) . str_repeat(pack('Vv', 3, 0x00f7), 60000);
		$file = sys_get_temp_dir() . '/mpdf-limits-' . getmypid() . '.wmf';
		file_put_contents($file, $wmf);

		$start = microtime(true);
		$pdf = $this->render('<img src="' . $file . '" />');
		unlink($file);

		$this->assertStringStartsWith('%PDF', $pdf);
		$this->assertLessThan(5, microtime(true) - $start);
	}

}
