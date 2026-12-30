<?php

namespace Mpdf\Css;

class CommentParser
{
	/**
	 * Remove mPDF-specific and general HTML comments from content.
	 *
	 * Removes <!--mpdf and mpdf--> markers and all HTML comments.
	 *
	 * @param string $html HTML content to clean
	 * @return string HTML with comments removed
	 */
	public function removeHtmlComments($html)
	{
		$html = preg_replace('/<!--mpdf/i', '', $html);
		$html = preg_replace('/mpdf-->/i', '', $html);
		$html = preg_replace('/<!--.*?-->/s', ' ', $html);
		return $html;
	}

	/**
	 * Remove HTML and CSS comments from style blocks.
	 *
	 * Removes both HTML comments (<!-- -->) and CSS comments from
	 * <style> tag contents while preserving the structure.
	 *
	 * @param string $html HTML content with style tags
	 * @return string HTML with cleaned style blocks
	 */
	public function removeCommentsFromStyleBlocks($html)
	{
		$cleaned = preg_replace_callback('/(<style.*?>)(.*?)(<\/style>)/si', function ($m) {
			$sub = str_replace(['<!--', '-->'], ' ', $m[2]);

			return $m[1] . preg_replace('|/\*.*?\*/|s', ' ', $sub) . $m[3];
		}, $html);

		return $cleaned === null ? $html : $cleaned;
	}
}
