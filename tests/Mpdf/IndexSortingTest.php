<?php

namespace Mpdf;

class IndexSortingTest extends BaseMpdfTest
{

	public function testIndexEntriesAreSortedByCollationLocaleWithoutDiagnostics()
	{
		$diagnostics = [];

		set_error_handler(function ($errno, $errstr) use (&$diagnostics) {
			if (error_reporting() & $errno) {
				$diagnostics[] = $errstr;
			}

			return true;
		});

		try {
			$this->mpdf->WriteHTML(
				'<p>zebra<indexentry content="zebra" /></p><p>Apple<indexentry content="Apple" /></p>'
				. '<p>émile<indexentry content="émile" /></p><p>mango<indexentry content="mango" /></p>'
				. '<pagebreak /><indexinsert collation="C" />'
			);
		} finally {
			restore_error_handler();
		}

		$this->assertSame([], $diagnostics);
		$this->assertSame(['Apple', 'mango', 'zebra', 'émile'], array_column($this->mpdf->Reference, 't'));
	}

	/**
	 * @requires extension intl
	 * @dataProvider collatorLocaleProvider
	 */
	public function testIndexEntriesAreSortedWithCollator($locale, $expected)
	{
		$this->mpdf->WriteHTML(
			'<p>zebra<indexentry content="zebra" /></p><p>ärlig<indexentry content="ärlig" /></p>'
			. '<p>Apple<indexentry content="Apple" /></p><pagebreak /><indexinsert collation="' . $locale . '" />'
		);

		$this->assertSame($expected, array_column($this->mpdf->Reference, 't'));
	}

	public function collatorLocaleProvider()
	{
		return [
			['de_DE', ['Apple', 'ärlig', 'zebra']],
			['de_DE.UTF-8', ['Apple', 'ärlig', 'zebra']],
			['sv_SE.UTF-8', ['Apple', 'zebra', 'ärlig']],
		];
	}

}
