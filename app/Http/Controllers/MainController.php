<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Staticseo;
use App\Models\Banner;
use App\Models\Counter;
use App\Models\About;
use App\Models\Product;
use App\Models\Category;
use App\Models\Application;
use App\Models\why_choose_us;
use App\Models\Testimonial;
use App\Models\Blog;
use App\Models\Client;
use App\Models\MissionVision;
use App\Models\Contact;
use App\Models\Footer;
use App\Models\Title;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactEmail;
use App\Models\Capabilities;
use App\Models\Feature;
use App\Models\ApplicationCategory; 
use App\Http\Requests\InquiryStoreRequest;
use App\Http\Requests\Menu\StaticSeoRequest;
use Illuminate\Support\Facades\Log;

class MainController extends Controller
{
    
    public function index()
    {
        $banner = Banner::select('*')->get();
        $counter = Counter::select('*')->get();
        $about = About::select('*')->where('id',1)->first();
        $feature = Feature::orderBy('id', 'desc')->get();
        $category = Category::select('*')->get();
        $categories = ApplicationCategory::select('*')->get();
        $application = Application::select('*')->get();
        $wcs = why_choose_us::select('*')->get();
        $testimonial = Testimonial::select('*')->get();
        $blog = Blog::select('*')->get();
        $client = Client::select('*')->get();
        $title1 = Title::select('*')->where('id',1)->first();
        $title2 = Title::select('*')->where('id',2)->first();
        $title3 = Title::select('*')->where('id',3)->first();
        $title4 = Title::select('*')->where('id',4)->first();
        $title5 = Title::select('*')->where('id',5)->first();
        $title6 = Title::select('*')->where('id',6)->first();
        return view('Frontend.index',compact('banner','counter','about','feature','category','application','wcs','testimonial','blog','client','title1','title2','title3','title4','title5', 'title6', 'categories'));
    
    }
    public function about()
    {
        $about = About::select('*')->where('id',1)->first();
        $mv = MissionVision::select('*')->where('id',1)->first();
        $wcs = why_choose_us::select('*')->get();
        $client = Client::select('*')->get();
        $title3 = Title::select('*')->where('id',3)->first();
        return view('Frontend.about',compact('about','wcs','client','mv','title3'));
        
    }
    public function product()
    {
        $category = Category::select('*')->get();
        return view('Frontend.product',compact('category'));
            
    }

    // public function productsingle($slug)
    // {
    //     $category1 = Category::select('*')->where('slug',$slug)->first();
    //     $product1 = Product::select('*')->where('category_id',$category1->id)->get();
    //     return view('Frontend.product-single',compact('product1','category1'));
        
    // }
    
    public function productsingle($slug)
    {
        $category = Category::with('specifications')->where('slug', $slug)->first();
        
        if (!$category) {
            abort(404, 'Category not found');
        }
        
        $product1 = Product::where('category_id', $category->id)->get();
        
        return view('Frontend.product-single', compact('product1', 'category'));
    }
    public function productdetails($slug)
    {
        $product = Product::select('*')->where('slug',$slug)->first();
        return view('Frontend.product-details',compact('product'));
                
    }
    public function services(){
        
        return view('Frontend.service');
                
    }
    public function capabilities()
    {
        $datas = Capabilities::all();
        return view('Frontend.capabilities-details',compact('datas'));
                    
    }
    public function blog()
    {
        $blog = Blog::select('*')->get();
        return view('Frontend.blog',compact('blog'));
                    
    }
    public function  blogdetails($slug)
    {
        $blog = Blog::select('*')->where('slug',$slug)->first();
        $latest_blog = Blog::latest()->take(3)->get();
  
        return view('Frontend.blog-details',compact('blog','latest_blog'));
                    
    }
    public function contact()
    {
        $footer = Footer::select('*')->where('id',1)->first();
        return view('Frontend.contact',compact('footer'));
                        
    }
    public function staticseo()
    {
        $data = DB::table('staticseos')->select('*')->where('id', 1)->first();
        return view('admin.Menu.show', compact('data'));
    }
    // public function updatestatic(Request $request)
    // {
    //     $data = Staticseo::find(1);
       
    //     $filename = "";
    //     $destination = public_path('Backend/images/banners');
    //         if ($request->hasfile('ogimage')) {
    //             $file = $request->file('ogimage');
        
    //             // Remove old image
    //             $userImage = public_path("Backend/images/banners/{$data->ogimage}");
    //             if (file_exists($userImage)) {
    //                 unlink($userImage);
    //             }
        
    //             // Upload Image
    //             $filename = "banner-" . strtotime(date('d-m-Y h:i:s')) . "." . $file->getClientOriginalExtension();
    //             $file->move($destination, $filename);
    //             $data->ogimage = $filename;
    //         }

    //         $data->update($request->except('ogimage')); // Exclude the 'image' field from the update

    //         return redirect()->route('menu.index')->with('success', 'Seo updated successfully');
    // }
    
    public function updatestatic(StaticSeoRequest $request)
    {
        $data = Staticseo::findOrFail(1);
        $destination = public_path('Backend/images/banners');
    
        if ($request->hasFile('ogimage')) {
            $file = $request->file('ogimage');
    
            // Remove old image
            $oldImagePath = $destination . '/' . $data->ogimage;
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
    
            // Upload new image
            $filename = "banner-" . time() . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);
            $data->ogimage = $filename;
        }
    
        // Update other SEO fields
        $data->meta_title = $request->meta_title;
        $data->meta_description = $request->meta_description;
        $data->meta_keyword = $request->meta_keyword;
        $data->meta_canonical = $request->meta_canonical;
    
        $data->save();
    
        return redirect()->route('menu.index')->with('success', 'SEO updated successfully.');
    }
    
    // public function inquiry_store(InquiryStoreRequest $request)
    // {
    //     $input = request()->except(['_token', '_method']);
    //     Contact::create($input);

    //     $mail = Mail::to('novopacks5@gmail.com');
    //     $mail->send(new ContactEmail($input));

    //     return back()->with('success', 'Your inquiry has been submitted successfully!');
    // }

//     public function inquiry(){
//         $inquiry = Contact::all();
//         return view ('admin.inquiry',compact('inquiry'));
//     }
//   public function inquirydestroy(Request $request)
//     {
//         $inquiry = Contact::find($request->id); // Assuming $request contains 'id'
        
//         if ($inquiry) {
//             $inquiry->delete();
//         }
        
//         return redirect()->route('inquiry');
//     }

    public function inquiry_store(InquiryStoreRequest $request)
    {
        try {
            $input = $request->sanitized();

            // Prevent duplicate entries based on email
            $contact = Contact::firstOrCreate(
                ['email' => $input['email']],
                $input
            );

            // Send email notification
            try {
                Mail::to('novopacks5@gmail.com')->send(new ContactEmail($input));
            } catch (\Exception $mailException) {
                Log::error('Failed to send inquiry email: ' . $mailException->getMessage());
            }

            return redirect()->back()
            ->with('success', 'Thank you! Your inquiry has been submitted successfully. We will get back to you soon.');
        } catch (\Exception $e) {
            Log::error('Inquiry submission failed: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }
    public function inquiry()
    {
        // $inquiry = Contact::latest()->get();
        $inquiry = Contact::latest()->paginate(10);
        return view('admin.inquiry', compact('inquiry'));
    }

    public function inquirydestroy($id)
    {
        try {
            $inquiry = Contact::findOrFail($id);
            $inquiry->delete();
            
            return redirect()->route('inquiry')->with('success', 'Inquiry deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete inquiry: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 'Failed to delete inquiry.');
        }
    }
    
    public function catalogueInquiryStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:50',
            'phone' => 'required|digits:10',
            'email' => 'required|email',
            'address' => 'required|string|min:5|max:200',
            'message' => 'nullable|string|min:10',
        ]);
    
        Contact::create($request->all());
    
        return redirect()->back()->with('success', 'Your inquiry has been submitted successfully.');
    }

}   