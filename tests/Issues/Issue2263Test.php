<?php
/**
 * Issue 2263 regression test.
 *
 * @category Tests
 * @package  Issues
 * @author   Basheer Muhammad Abbas <basheermuhammad2685@gmail.com>
 * @license  http://www.gnu.org/copyleft/lesser.html GNU Lesser General Public License
 * @link     https://github.com/mpdf/mpdf/issues/2263
 */
namespace Issues;

/**
 * Tests for issue 2263.
 *
 * @category Tests
 * @package  Issues
 * @author   Basheer Muhammad Abbas <basheermuhammad2685@gmail.com>
 * @license  http://www.gnu.org/copyleft/lesser.html GNU Lesser General Public License
 * @link     https://github.com/mpdf/mpdf/issues/2263
 */
class Issue2263Test extends \Yoast\PHPUnitPolyfills\TestCases\TestCase
{
    /**
     * Tests cursor positioning after closing columns containing an image.
     *
     * @return void
     */
    public function testClosingColumnsAfterImageDoesNotMoveCursorBelowPage()
    {
        $png = sys_get_temp_dir() . '/mpdf-column-repro.png';

        $im = imagecreatetruecolor(600, 800);
        imagefill($im, 0, 0, imagecolorallocate($im, 170, 170, 170));
        imagepng($im, $png);
        imagedestroy($im);

        $mpdf = new \Mpdf\Mpdf(['format' => [210, 297]]);

        $text = str_repeat('The quick brown fox jumps over the lazy dog. ', 60);

        $html = '<columns column-count="2" column-gap="7" /><p>' . $text . '</p>';
        $html .= '<img src="' . $png . '" style="width:80mm;height:120mm" />';
        $html .= '<columns column-count="1" />';

        $mpdf->WriteHTML($html);

        $this->assertLessThanOrEqual(
            $mpdf->h - $mpdf->bMargin,
            $mpdf->y
        );

        $mpdf->WriteHTML('<h1>Next heading</h1>');

        $this->assertEquals(1, $mpdf->page);

        unlink($png);
    }
}