<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Plan;
use App\Traits\Seo;

class FeaturesController extends Controller
{
    use Seo;

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $features = get_features();

        $faqs = Post::where('type','faq')->where('featured',1)->where('lang',app()->getLocale())->with('excerpt')->latest()->get();

        $this->metadata('seo_features');

        return view('frontend.features.list',compact('features','faqs'));
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $feature = get_features(false, null, $slug)->first();

        abort_if(empty($feature),404);

        $plans = Plan::where('status',1)->where('is_featured',1)->latest()->get();

        $meta['title'] = $feature->title ?? '';
        $meta['description'] = $feature->excerpt->value ?? '';
        $meta['preview'] = $feature->preview->value ?? '';

        $this->pageMetaData($meta);
        return view('frontend.features.show',compact('plans','feature'));
    }
}
