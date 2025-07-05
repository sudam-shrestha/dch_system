<?php

namespace App\Models;

use DOMDocument;
use Illuminate\Database\Eloquent\Casts\Attribute; 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\HtmlString;

class VehicleType extends Model
{
    //
    protected $fillable = [
        'name',
        'svg_icon',
        'estimated_price',
        'capacity',
    ];
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
    public function car_bookings(): HasMany
    {
        return $this->hasMany(CarBooking::class);
    }
    protected function svgIconHtml(): Attribute
    {
        return Attribute::get(function () {
            // Return an empty string if the icon is not set
            if (!$this->svg_icon) {
                return new HtmlString('');
            }

            // Create a new DOMDocument to parse the SVG
            $dom = new DOMDocument();
            
            // Use @ to suppress warnings from malformed SVGs, handle failure gracefully
            if (!@$dom->loadXML($this->svg_icon)) {
                // If parsing fails, return the original SVG (or an empty string)
                return new HtmlString($this->svg_icon);
            }

            // Get the root <svg> element
            $svgElement = $dom->documentElement;

            // Set the desired attributes. This will add or overwrite existing ones.
            $svgElement->setAttribute('width', '30');
            $svgElement->setAttribute('height', '30');
            
            // It's also a great idea to add Tailwind classes for consistency
            $svgElement->setAttribute('class', 'h-8 w-8 text-gray-500');

            // Save the modified SVG back to a string
            $modifiedSvg = $dom->saveXML($svgElement);

            // Return the result as a safe HTML string
            return new HtmlString($modifiedSvg);
        });
    }
}
