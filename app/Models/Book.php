<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'price',
        'stock',
        'book_cate_id',
        // legacy/alternate column present in DB schema
        'book_category_id',
    ];

    public function category()
    {
        return $this->belongsTo(BookCate::class, 'book_cate_id');
    }

    public function borrowRecords()
    {
        return $this->hasMany(BorrowRecord::class);
    }

    /**
     * Generate a lightweight SVG cover as a data URL based on the book title.
     * This avoids external services and produces a small representative image.
     * Returns a string suitable for an <img src="..."> attribute.
     *
     * @param int $width
     * @param int $height
     * @return string
     */
    public function coverSvg(int $width = 120, int $height = 160): string
    {
        $title = $this->title ?? 'Untitled';
        $author = $this->author ?? '';

        // compute a background color from the title hash
        $hash = crc32($title);
        $bg = sprintf('#%06x', $hash & 0xFFFFFF);

        $titleShort = htmlspecialchars(mb_strimwidth($title, 0, 18, '...'));
        $authorShort = htmlspecialchars(mb_strimwidth($author, 0, 20, ''));

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='{$width}' height='{$height}' viewBox='0 0 {$width} {$height}'>";
        $svg .= "<rect width='100%' height='100%' fill='{$bg}' />";
        $svg .= "<g fill='#ffffff' font-family='Arial, Helvetica, sans-serif' text-anchor='middle'>";
        $svg .= "<text x='50%' y='45%' font-size='16' font-weight='700'>{$titleShort}</text>";
        if ($authorShort !== '') {
            $svg .= "<text x='50%' y='65%' font-size='12'>{$authorShort}</text>";
        }
        $svg .= "</g></svg>";

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }

    /**
     * Return the raw SVG string (not URL-encoded).
     */
    public function coverSvgRaw(int $width = 120, int $height = 160): string
    {
        $title = $this->title ?? 'Untitled';
        $author = $this->author ?? '';

        $hash = crc32($title);
        $bg = sprintf('#%06x', $hash & 0xFFFFFF);

        $titleShort = htmlspecialchars(mb_strimwidth($title, 0, 18, '...'));
        $authorShort = htmlspecialchars(mb_strimwidth($author, 0, 20, ''));

        $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='{$width}' height='{$height}' viewBox='0 0 {$width} {$height}'>";
        $svg .= "<rect width='100%' height='100%' fill='{$bg}' />";
        $svg .= "<g fill='#ffffff' font-family='Arial, Helvetica, sans-serif' text-anchor='middle'>";
        $svg .= "<text x='50%' y='45%' font-size='16' font-weight='700'>{$titleShort}</text>";
        if ($authorShort !== '') {
            $svg .= "<text x='50%' y='65%' font-size='12'>{$authorShort}</text>";
        }
        $svg .= "</g></svg>";

        return $svg;
    }
}
