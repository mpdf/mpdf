<?php

namespace Issues;

class Issue2098Test extends \Mpdf\BaseMpdfTest
{

	/**
	 * @dataProvider invalidUtf8Provider
	 */
	public function testInvalidUtf8Throws($html)
	{
		$this->expectException(\Mpdf\MpdfException::class);

		$this->mpdf->WriteHTML($html);
	}

	public function invalidUtf8Provider()
	{
		return [
			'truncated character' => ["abc\xC3"],
			'character above U+10FFFF' => ["abc\xF4\x90\x80\x80"],
		];
	}

	public function testInvalidUtf8ThrowsWithCustomErrorHandler()
	{
		$this->expectException(\Mpdf\MpdfException::class);

		set_error_handler(function () {
			return true;
		});

		try {
			$this->mpdf->WriteHTML(" \x82\xCF ");
		} finally {
			restore_error_handler();
		}
	}

}
