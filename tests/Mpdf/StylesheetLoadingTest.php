<?php

namespace Mpdf;

use Mockery;
use Mpdf\File\LocalContentLoaderInterface;
use Mpdf\File\StreamWrapperChecker;
use Mpdf\Http\ClientInterface;
use Mpdf\Utils\Path;
use Psr\Log\NullLogger;

class StylesheetLoadingTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private $dir;

	private $server;

	protected function set_up()
	{
		parent::set_up();

		$this->server = $_SERVER;
		$this->dir = sys_get_temp_dir() . '/mpdf-stylesheet-loading-' . getmypid();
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

	public function testImportIsOnlyReadFromStyleBlocks()
	{
		$mpdf = new Mpdf();
		$loader = new \Mpdf\Css\CssLoader($mpdf, Mockery::mock(AssetFetcher::class), Mockery::mock(Cache::class));

		$this->assertSame([], $loader->extractExternalStylesheetUrls('<p>@import url(http://127.0.0.1/a.css)</p><p>@import "b.css";</p>'));
		$this->assertSame(['a.css', 'b.css'], $loader->extractExternalStylesheetUrls('<style>@import url(a.css); @import "b.css";</style>'));
	}

	public function testStylesheetsAreNotJoinedIntoOneRule()
	{
		file_put_contents($this->dir . '/p.css', 'body{lang:');
		file_put_contents($this->dir . '/secret.txt', 'FILEMARKER');
		file_put_contents($this->dir . '/s.css', '}');

		$mpdf = new Mpdf();
		$mpdf->WriteHTML(
			'<link rel="stylesheet" href="' . $this->dir . '/p.css">'
			. '<link rel="stylesheet" href="' . $this->dir . '/secret.txt">'
			. '<link rel="stylesheet" href="' . $this->dir . '/s.css"><p>x</p>'
		);

		$this->assertFalse(stripos($mpdf->Output('', 'S'), 'FILEMARKER'));
	}

	public function testSelfImportingStylesheetIsLoadedOnce()
	{
		file_put_contents($this->dir . '/loop.css', '@import url(loop.css); p { color: red }');

		$mpdf = new Mpdf();
		$mpdf->WriteHTML('<link rel="stylesheet" href="' . $this->dir . '/loop.css"><p>x</p>');

		$this->assertStringStartsWith('%PDF', $mpdf->Output('', 'S'));
	}

}
