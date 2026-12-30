<?php

namespace Mpdf;

use Mockery;
use Mpdf\File\LocalContentLoaderInterface;
use Mpdf\File\StreamWrapperChecker;
use Mpdf\Http\ClientInterface;
use Mpdf\Utils\Path;
use Psr\Log\NullLogger;

class AssetAccessTest extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private $dir;

	private $server;

	protected function set_up()
	{
		parent::set_up();

		$this->server = $_SERVER;
		$this->dir = sys_get_temp_dir() . '/mpdf-asset-access-' . getmypid();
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

	/**
	 * @dataProvider dataProviderWrappers
	 */
	public function testWrapperAllowList($path, $blocked)
	{
		$checker = new StreamWrapperChecker(new Mpdf());

		$this->assertSame($blocked, $checker->hasBlacklistedStreamWrapper($path));
	}

	public function dataProviderWrappers()
	{
		return [
			['phar:\\\\C:\\uploads\\evil.phar\\x', true],
			['phar:/\\tmp/evil.phar/x', true],
			['PHP://filter/resource=/etc/passwd', true],
			['gopher://127.0.0.1:6379/_PING', true],
			['dict://127.0.0.1:11211/info', true],
			['compress.zlib:///tmp/a.gz', true],
			['data:/text/css;base64,QQ==', true],
			['http://example.com/a.png', false],
			['https://example.com/a.png', false],
			['file:///tmp/a.png', false],
			['/tmp/a.png', false],
			['C:/tmp/a.png', false],
			['img/a.png', false],
		];
	}

	/**
	 * @dataProvider dataProviderNotLocal
	 */
	public function testPathIsNotOpenedLocally($path, $originalSrc, $basepath, $requests)
	{
		$mpdf = new Mpdf();
		$mpdf->basepath = $basepath;

		$loader = Mockery::mock(LocalContentLoaderInterface::class);
		$loader->shouldNotReceive('load');

		$http = Mockery::mock(ClientInterface::class);
		$http->shouldReceive('sendRequest')->times($requests)->andReturn(new \Mpdf\PsrHttpMessageShim\Response());

		$fetcher = new AssetFetcher($mpdf, $loader, $http, new NullLogger());

		try {
			$this->assertSame('', (string) $fetcher->fetchDataFromPath($path, $originalSrc));
		} catch (\Mpdf\Exception\AssetFetchingException $e) {
			$this->assertStringContainsString('invalid stream', $e->getMessage());
		}
	}

	public function dataProviderNotLocal()
	{
		return [
			['@/php://filter/resource=' . __FILE__, '', '', 1],
			['./php://filter/resource=' . __FILE__, '', '', 0],
			[':/php://filter/resource=' . __FILE__, '', '', 1],
			['AAphp://filter/resource=' . __FILE__, '', '', 0],
			['x.gz', '', 'compress.zlib://' . __DIR__ . '/', 0],
			['//127.0.0.1/a.png', '', '', 1],
			['//127.0.0.1/a.png', '//127.0.0.1/a.png', '', 1],
			['a.png', '', 'http://127.0.0.1/', 1],
			['http://127.0.0.1/a.png', '', '', 1],
			['missing.png', 'http://127.0.0.1/a.png', '', 0],
		];
	}

	public function testLocalPathNeedsFileWrapper()
	{
		$mpdf = new Mpdf(['whitelistStreamWrappers' => ['https']]);
		$fetcher = new AssetFetcher($mpdf, new \Mpdf\File\LocalContentLoader(), Mockery::mock(ClientInterface::class), new NullLogger());

		$this->expectException(\Mpdf\Exception\AssetFetchingException::class);

		$fetcher->fetchDataFromPath(__FILE__);
	}

	public function testDocumentRootPathCannotBeTraversed()
	{
		$_SERVER['DOCUMENT_ROOT'] = $this->dir;

		$this->assertSame('http://192.0.2.1/../../etc/passwd', Path::normalizeLocalFilePath('http://192.0.2.1/../../etc/passwd'));
		$this->assertSame('http://192.0.2.1/%2e%2e/etc/passwd', Path::normalizeLocalFilePath('http://192.0.2.1/%2e%2e/etc/passwd'));
		$this->assertSame($this->dir . '/css/a.css', Path::normalizeLocalFilePath('http://192.0.2.1/css/a.css'));
	}

}
