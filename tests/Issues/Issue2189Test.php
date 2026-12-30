<?php

namespace Issues;

class Issue2189Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{

	private $text;

	protected function set_up()
	{
		parent::set_up();

		$this->text = str_repeat('Lorem ipsum dolor sit amet consectetur. ', 6) . 'Last line here.';
	}

	public function testLastLineIsJustified()
	{
		$lines = $this->renderLines('text-align: justify; text-align-last: justify');

		$this->assertCount(3, $lines);
		$this->assertTrue($lines[2]['spaced']);
	}

	public function testSingleWordIsNotStretched()
	{
		$this->assertFalse($this->isLetterSpaced('Word'));
		$this->assertFalse($this->isLetterSpaced('W'));
		$this->assertTrue($this->isLetterSpaced('Two words'));
	}

	public function testLineWithoutSpacesIsSpacedByCharacter()
	{
		$config = ['mode' => '+aCJK', 'autoScriptToLang' => true, 'autoLangToFont' => true];

		foreach (['漢字仮名交文', 'ภาษาไทย', 'ພາສາລາວ', 'ភាសាខ្មែរ', 'မြန်မာစာ', 'བོད་ཡིག'] as $text) {
			$this->assertTrue($this->isLetterSpaced($text, $config), $text);
		}
		$this->assertFalse($this->isLetterSpaced('漢', $config));
	}

	public function testDotLeadersAreKept()
	{
		$this->assertFalse($this->isLetterSpaced('Chapter one<dottab />12'));
	}

	public function testAutoKeepsLastLineUnjustified()
	{
		$lines = $this->renderLines('text-align: justify; text-align-last: auto');

		$this->assertCount(3, $lines);
		$this->assertTrue($lines[1]['spaced']);
		$this->assertFalse($lines[2]['spaced']);
	}

	public function testLastLineIsAlignedRight()
	{
		$lines = $this->renderLines('text-align: justify; text-align-last: right');

		$this->assertCount(3, $lines);
		$this->assertSame($lines[0]['x'], $lines[1]['x']);
		$this->assertGreaterThan($lines[0]['x'], $lines[2]['x']);
	}

	public function testLastLineIsCentered()
	{
		$right = $this->renderLines('text-align-last: right');
		$center = $this->renderLines('text-align-last: center');

		$this->assertGreaterThan($center[0]['x'], $center[2]['x']);
		$this->assertLessThan($right[2]['x'], $center[2]['x']);
	}

	public function testLineBeforeForcedBreakIsAligned()
	{
		$lines = $this->renderLines('text-align-last: right', '<br>Short');

		$this->assertCount(4, $lines);
		$this->assertGreaterThan($lines[2]['x'], $lines[3]['x']);
	}

	public function testValueIsInherited()
	{
		$lines = $this->renderLines('', '', 'text-align-last: right');

		$this->assertGreaterThan($lines[0]['x'], $lines[2]['x']);
	}

	public function testPositionedBlockIsAligned()
	{
		foreach (['absolute', 'fixed'] as $position) {
			$lines = $this->renderLines('', '', 'position: ' . $position . '; width: 150mm; text-align-last: right');

			$this->assertCount(4, $lines);
			$this->assertGreaterThan($lines[0]['x'], $lines[3]['x'], $position);
		}
	}

	public function testJustifyKeepsTheWidthOfAPositionedBlock()
	{
		foreach (['absolute', 'fixed'] as $position) {
			foreach (['right: 30mm', 'left: 30mm'] as $offset) {
				$style = 'position: ' . $position . '; ' . $offset . '; background-color: #ff0000; ';
				$expected = $this->renderBox('<div style="' . $style . '">Two words</div>');

				$this->assertCount(4, $expected);
				$this->assertSame($expected, $this->renderBox('<div style="' . $style . 'text-align-last: justify">Two words</div>'));
				$this->assertSame($expected, $this->renderBox('<div style="' . $style . '"><p style="text-align-last: justify">Two words</p></div>'));
				$this->assertSame($expected, $this->renderBox('<style>body { text-align-last: justify }</style><div style="' . $style . '">Two words</div>'));
			}
		}
	}

	public function testIndentKeepsTheBoxAndLinesOfAPositionedBlock()
	{
		$texts = ['Two words', 'Two words<br>and three more', $this->text];

		foreach (['left', 'right', 'center', 'justify'] as $align) {
			foreach (['10mm', '-8mm'] as $indent) {
				$style = 'position: absolute; right: 30mm; background-color: #ff0000; text-indent: ' . $indent . '; text-align: ' . $align . '; ';
				foreach ($texts as $text) {
					$expected = $this->renderBox('<div style="' . $style . '">' . $text . '</div>');

					$this->assertCount(4, $expected);
					foreach (['left', 'right', 'center', 'justify'] as $last) {
						$box = $this->renderBox('<div style="' . $style . 'text-align-last: ' . $last . '">' . $text . '</div>');
						$this->assertSame($expected, $box, $style . $last);
					}
				}
			}
		}
	}

	public function testIndentFollowsTextAlign()
	{
		$text = '<p style="background-color: #ff0000; text-indent: 20mm; %s">Two words</p>';

		foreach (['left', 'right', 'justify'] as $last) {
			$this->assertSame(
				$this->renderTextStart(sprintf($text, 'text-align: center; text-align-last: ' . $last)),
				$this->renderTextStart(sprintf(str_replace('20mm', '0', $text), 'text-align: ' . $last . '; text-align-last: ' . $last)),
				$last
			);
		}

		$this->assertGreaterThan(
			$this->renderTextStart(sprintf($text, 'text-align: center')),
			$this->renderTextStart(sprintf($text, 'text-align: left; text-align-last: center'))
		);
	}

	public function testJustifyKeepsTheWidthOfALineThatOnlyFitsWithItsNegativeIndent()
	{
		$text = '<p style="margin: 0 18mm; text-indent: -8mm">Lorem ipsum dolor sit amet</p>';
		$style = 'position: absolute; right: 164mm; background-color: #ff0000; ';
		$expected = $this->renderBox('<div style="' . $style . '">' . $text . '</div>');

		$this->assertCount(4, $expected);
		$this->assertSame($expected, $this->renderBox('<div style="' . $style . 'text-align-last: justify">' . $text . '</div>'));
	}

	public function testEndIsLeftInRtlBlocks()
	{
		$start = $this->renderLines('text-align-last: start', '', '', 'rtl');
		$end = $this->renderLines('text-align-last: end', '', '', 'rtl');

		$this->assertGreaterThan($end[2]['x'], $start[2]['x']);
		$this->assertLessThanOrEqual($end[0]['x'], $end[2]['x']);
	}

	private function isLetterSpaced($text, array $config = [])
	{
		$mpdf = new \Mpdf\Mpdf($config);
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML('<p style="text-align-last: justify">' . $text . '</p>');

		return preg_match('/[1-9][\d.]* Tc/', $mpdf->OutputBinaryData()) === 1;
	}

	private function renderBox($html)
	{
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);

		preg_match('/([\d.]+) ([\d.]+) ([\d.]+) (-[\d.]+) re/', $mpdf->OutputBinaryData(), $match);

		return array_slice($match, 1);
	}

	private function renderTextStart($html)
	{
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetCompression(false);
		$mpdf->WriteHTML($html);

		preg_match('/BT ([\d.]+) /', $mpdf->OutputBinaryData(), $match);

		return (float) $match[1];
	}

	private function renderLines($style, $suffix = '', $parentStyle = '', $dir = 'ltr')
	{
		$mpdf = new \Mpdf\Mpdf();
		$mpdf->SetCompression(false);

		$mpdf->WriteHTML(
			'<div style="' . $parentStyle . '"><p dir="' . $dir . '" style="' . $style . '">'
			. $this->text . $suffix . '</p></div>'
		);

		preg_match_all('/BT ([\d.]+) [\d.]+ Td  ([\d.]+ Tc )?/', $mpdf->OutputBinaryData(), $matches, PREG_SET_ORDER);

		$lines = [];
		foreach ($matches as $match) {
			$lines[] = ['x' => (float) $match[1], 'spaced' => !empty($match[2])];
		}

		return $lines;
	}

}
