<?php

namespace Issues;

use Mpdf\Mpdf;
use Mpdf\Output\Destination;

class Issue2272Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	/**
	 * @var string
	 */
	private $tempDir;

	protected function set_up()
	{
		parent::set_up();

		$this->tempDir = sys_get_temp_dir() . '/mpdf-issue-2272-' . uniqid('', true);
		mkdir($this->tempDir, 0777, true);
	}

	protected function tear_down()
	{
		$this->removeDirectory($this->tempDir);

		parent::tear_down();
	}

	public function testTtcFontIdIsAssignedFromFontDataConfiguration()
	{
		$ttcFile = 'issue2272.ttc';
		$this->createTwoFontTtc(
			__DIR__ . '/../../ttfonts/DejaVuSans.ttf',
			__DIR__ . '/../../ttfonts/DejaVuSerif.ttf',
			$this->tempDir . '/' . $ttcFile
		);

		$mpdf = new Mpdf([
			'tempDir' => $this->tempDir . '/cache',
			'fontDir' => [$this->tempDir],
			'fontdata' => [
				'ttcfirst' => [
					'R' => $ttcFile,
					'TTCfontID' => [
						'R' => 1,
					],
				],
				'ttcsecond' => [
					'R' => $ttcFile,
					'TTCfontID' => [
						'R' => 2,
					],
				],
			],
			'default_font' => 'ttcfirst',
		]);

		$mpdf->AddFont('ttcfirst');
		$mpdf->AddFont('ttcsecond');

		$this->assertSame(1, $mpdf->fonts['ttcfirst']['TTCfontID']);
		$this->assertSame(2, $mpdf->fonts['ttcsecond']['TTCfontID']);
		$this->assertSame('DejaVuSans', $mpdf->fonts['ttcfirst']['name']);
		$this->assertSame('DejaVuSerif', $mpdf->fonts['ttcsecond']['name']);

		$mpdf->WriteHTML('<p style="font-family: ttcfirst;">First</p><p style="font-family: ttcsecond;">Second</p>');
		$pdf = $mpdf->Output('', Destination::STRING_RETURN);

		$this->assertStringContainsString('DejaVuSans', $pdf);
		$this->assertStringContainsString('DejaVuSerif', $pdf);
	}

	public function testLegacyMetricsAreRegeneratedForTheConfiguredTtcMember()
	{
		$ttcFile = 'issue2272.ttc';
		$this->createTwoFontTtc(
			__DIR__ . '/../../ttfonts/DejaVuSans.ttf',
			__DIR__ . '/../../ttfonts/DejaVuSerif.ttf',
			$this->tempDir . '/' . $ttcFile
		);

		$config = [
			'tempDir' => $this->tempDir . '/cache',
			'fontDir' => [$this->tempDir],
			'fontdata' => ['ttc' => ['R' => $ttcFile, 'TTCfontID' => ['R' => true]]],
			'default_font' => 'ttc',
		];
		$legacy = new Mpdf($config);
		$legacy->AddFont('ttc');
		$this->assertSame('DejaVuSans', $legacy->fonts['ttc']['name']);

		$config['fontdata']['ttc']['TTCfontID']['R'] = 2;
		$upgraded = new Mpdf($config);
		$upgraded->AddFont('ttc');
		$this->assertSame(2, $upgraded->fonts['ttc']['TTCfontID']);
		$this->assertSame('DejaVuSerif', $upgraded->fonts['ttc']['name']);
	}

	private function createTwoFontTtc($firstTtfPath, $secondTtfPath, $destinationPath)
	{
		$first = file_get_contents($firstTtfPath);
		$second = file_get_contents($secondTtfPath);

		$headerSize = 20;
		$firstOffset = $headerSize;
		$secondOffset = $firstOffset + strlen($first);

		$ttcHeader = 'ttcf' . pack('NNNN', 0x00010000, 2, $firstOffset, $secondOffset);
		$firstShifted = $this->shiftTableOffsets($first, $firstOffset);
		$secondShifted = $this->shiftTableOffsets($second, $secondOffset);

		file_put_contents($destinationPath, $ttcHeader . $firstShifted . $secondShifted);
	}

	private function shiftTableOffsets($ttfData, $delta)
	{
		$numTables = unpack('n', substr($ttfData, 4, 2))[1];
		for ($i = 0; $i < $numTables; $i++) {
			$offsetPos = 12 + ($i * 16) + 8;
			$tableOffset = unpack('N', substr($ttfData, $offsetPos, 4))[1];
			$ttfData = substr_replace($ttfData, pack('N', $tableOffset + $delta), $offsetPos, 4);
		}

		return $ttfData;
	}

	private function removeDirectory($dir)
	{
		if (!is_dir($dir)) {
			return;
		}

		$items = scandir($dir);
		foreach ($items as $item) {
			if ($item === '.' || $item === '..') {
				continue;
			}
			$path = $dir . '/' . $item;
			if (is_dir($path)) {
				$this->removeDirectory($path);
			} else {
				unlink($path);
			}
		}

		rmdir($dir);
	}

}
