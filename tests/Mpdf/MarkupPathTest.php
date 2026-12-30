<?php

namespace Mpdf;

use Mockery;
use Mpdf\File\LocalContentLoaderInterface;
use Mpdf\File\StreamWrapperChecker;
use Mpdf\Http\ClientInterface;
use Mpdf\Utils\Path;
use Psr\Log\NullLogger;

class MarkupPathTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private $dir;

	private $server;

	protected function set_up()
	{
		parent::set_up();

		$this->server = $_SERVER;
		$this->dir = sys_get_temp_dir() . '/mpdf-markup-path-' . getmypid();
		@mkdir($this->dir);
	}

	protected function tear_down()
	{
		$_SERVER = $this->server;
		array_map('unlink', glob($this->dir . '/*'));
		@rmdir($this->dir);
		Mockery::close();

		parent::tear_down();
	}

	public function testLinkTargetDoesNotRevealFileExistence()
	{
		$_SERVER['HTTP_HOST'] = 'site.example';
		$_SERVER['SCRIPT_NAME'] = '/index.php';

		$targets = [];
		foreach (['MarkupPathTest.php', 'MarkupPathTest.missing'] as $file) {
			$mpdf = new Mpdf();
			$mpdf->WriteHTML('<a href="tests/Mpdf/' . $file . '">x</a>');
			preg_match('~/URI \((.*?)\)~', $mpdf->Output('', 'S'), $m);
			$targets[] = dirname($m[1]);
		}

		$this->assertSame('http://site.example/tests/Mpdf', $targets[0]);
		$this->assertSame($targets[0], $targets[1]);
	}

	public function testOrigSrcAttributeFromMarkupIsIgnored()
	{
		$logger = new TestLogger();
		$mpdf = new Mpdf();
		$mpdf->setLogger($logger);
		$mpdf->WriteHTML('<img src="' . $this->dir . '/missing.jpg" orig_src="' . __DIR__ . '/../data/img/bayeux2.jpg" />');

		foreach ($logger->records as $record) {
			$this->assertStringNotContainsString('bayeux2', $record['message']);
		}
		$this->assertNotEmpty($logger->records);
	}

}
