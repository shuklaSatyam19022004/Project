<?php

namespace App\Controllers;
use App\Models\HomeModel;

class Home extends BaseController
{
    protected $homeModel;

    public function __construct()
    {
        $this->homeModel = new HomeModel();
    }

    // Shared data needed on every page (header dropdown)
    private function baseData(): array
    {
        return ['headerServices' => $this->homeModel->getServicesGroupedByCategory()];
    }

    public function index()
    {
        $data = $this->baseData();
        $data['banner']       = $this->homeModel->getBannerData();
        $data['about']        = $this->homeModel->getAboutData();
        $data['whyChooseUs']  = $this->homeModel->getwhyChooseUsData();
        $data['services']     = $this->homeModel->serviceList();
        $data['testimonials'] = $this->homeModel->getTestimonialData();
        $data['processSteps'] = $this->homeModel->getProcessSteps();
        $data['partners']     = $this->homeModel->getPartnersData();
        $data['blogs']        = $this->homeModel->getBlogsDataLimit();
        return $this->frontendLoad('index', $data);
    }

    public function aboutUs()
    {
        $data = $this->baseData();
        $data['about']       = $this->homeModel->getAboutData();
        $data['whyChooseUs'] = $this->homeModel->getwhyChooseUsData();
        $data['services']    = $this->homeModel->serviceList();
        return $this->frontendInnerLoad('about', $data);
    }

    public function services()
    {
        $data = $this->baseData();
        $data['categories'] = $this->homeModel->getServicesGroupedByCategory();
        return $this->frontendInnerLoad('services', $data);
    }

    public function serviceDetails($slug = null)
    {
        $data = $this->baseData();
        $data['service']    = $slug ? $this->homeModel->getServiceByslug($slug) : null;
        $data['categories'] = $this->homeModel->getServicesGroupedByCategory();
        $data['faqs']       = $this->homeModel->getFaqList();
        return $this->frontendInnerLoad('service-details', $data);
    }

    public function portfolio()
    {
        $data = $this->baseData();
        $data['portfolio'] = $this->homeModel->getPortfolioData();
        return $this->frontendInnerLoad('portfolio', $data);
    }

    public function faqs()
    {
        $data = $this->baseData();
        $data['faqs'] = $this->homeModel->getFaqsAll();
        return $this->frontendInnerLoad('faqs', $data);
    }

    public function blogs()
    {
        $data = $this->baseData();
        $data['blogs'] = $this->homeModel->getBlogsData();
        return $this->frontendInnerLoad('blogs', $data);
    }

    public function blogDetails($slug = null)
    {
        $data = $this->baseData();
        $data['blog']        = $slug ? $this->homeModel->getBlogDetailBySlug($slug) : null;
        $data['recentBlogs'] = $this->homeModel->getBlogsDataLimit();
        return $this->frontendInnerLoad('blog-details', $data);
    }

    public function contact()
    {
        $data = $this->baseData();
        $data['contactInfo'] = $this->homeModel->getContactInfo();
        return $this->frontendInnerLoad('contact', $data);
    }

    public function submitContact()
    {
        if ($this->request->getMethod() === 'POST') {
            $this->homeModel->saveContactEnquiry([
                'name'    => $this->request->getPost('first-name') . ' ' . $this->request->getPost('last-name'),
                'email'   => $this->request->getPost('email'),
                'subject' => $this->request->getPost('subject'),
                'message' => $this->request->getPost('message'),
                'date'    => date('Y-m-d H:i:s'),
            ]);
        }
        return redirect()->to('thank-you');
    }

    public function testimonial()
    {
        $data = $this->baseData();
        $data['testimonials'] = $this->homeModel->getTestimonialData();
        return $this->frontendInnerLoad('testimonial', $data);
    }

    public function thankYou()
    {
        return $this->frontendInnerLoad('thank-you', $this->baseData());
    }

    public function servicesByCategory($catSlug)
    {
        $data   = $this->baseData();
        $result = $this->homeModel->getServicesByCategorySlug($catSlug);
        $data['category'] = $result['category'];
        $data['services'] = $result['services'];
        return $this->frontendInnerLoad('services-category', $data);
    }

    public function termsConditions()
    {
        $data         = $this->baseData();
        $data['page'] = $this->homeModel->getLegalPage('terms');
        return $this->frontendInnerLoad('legal', $data);
    }

    public function privacyPolicy()
    {
        $data         = $this->baseData();
        $data['page'] = $this->homeModel->getLegalPage('privacy');
        return $this->frontendInnerLoad('legal', $data);
    }
}
