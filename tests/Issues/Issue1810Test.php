<?php

namespace Issues;

class Issue1810Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	public function testTableOverflowWrapWithNonBreakingSpacesDoesNotWarn()
	{
		$warning = null;

		set_error_handler(function ($errno, $errstr) use (&$warning) {
			$warning = $errstr;

			return true;
		});

		try {
			$mpdf = new \Mpdf\Mpdf(['mode' => 'c']);
			$mpdf->WriteHTML(
				'<table border="1" style="overflow:wrap;"><tr>'
				. '<td>Row 1</td><td>This&nbsp;cell&nbsp;has&nbsp;non-breaking-spaces</td><td>This is data</td>'
				. '</tr></table>'
			);
			$mpdf->Output('', 'S');
		} finally {
			restore_error_handler();
		}

		$this->assertNull($warning);
	}
}
