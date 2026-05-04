<?php

namespace App\Models;

use CodeIgniter\Model;
class HomeModel extends Model{

public function getBannerData(){
  return $this->db->table("banner")
  ->where('status', 1)
  ->get()
  ->getResultArray();
}

public function getPartnersData(){
  return $this->db->table('partners')
  ->where('status', 1)
  ->orderBy('sort_order','ASC')
  ->get()
  ->getResultArray();
}

public function getProcessSteps(){
  return $this->db->table('process_steps')
  ->where('status', 1)
  ->orderBy('sort_order','ASC')
  ->get()
  ->getResultArray();
}


public function getAboutData(){
  return $this->db->table('manage_about')
  ->get()
  ->getRowArray();
}

public function getwhyChooseUsData(){
  return $this->db->table('whychooseus')
  ->where('status', 1)
  ->orderBy('sort_order','ASC')
  ->get()
  ->getResultArray();
}


public function getTestimonialData(){
  return $this->db->table('testimonial')
  ->where('status',1)
  ->get()
  ->getResultArray();
}
 public function getFunFactData(){
  return $this->db->table('fun')
  ->get()
  ->getRowArray();

 }

 public function getFaqList(){
  return $this->db->table('faq')
  ->limit(5)
  ->get()
  ->getResultArray();
 }

 public function getFaqsList(){
   return $this->db->table('faq')
   ->where('type','faqs')
  ->get()
  ->getResultArray();
 }

//     public function getBlogCategory(){		
// 		return $this->db->table("categories")
//         ->get()
//         ->getResultArray();
        
// 	}

  public function getBlogsData(){
    return $this->db->table('blog')
    ->get()
    ->getResultArray();
  }

    public function getBlogDetailBySlug($slug){
    return $this->db->table('blog')
    ->where('slug',$slug)
    ->get()
    ->getRowArray();
  }

  public function getBlogsDataLimit(){
    return $this->db->table('blog')
    // ->where('status',1)
    ->limit(3)
    ->get()
    ->getResultArray();
  }
  


//   public function getRecentBlog(){
//     return $this->db->table('blog')
//     ->orderBy('id', 'DESC')
//     ->get()
//     ->getResultArray();
//   }
   
// public function getServiceListLimit(){
//   return $this->db->table('services')
//   // ->orderBy('id', 'DESC') 
//   ->where('id !=', 8)
//   ->limit(4)
//   ->get()
//   ->getResultArray();
// }

public function getServiceByslug($slug){
  return $this->db->table('services')
  ->where('slug',$slug)
  ->get()
  ->getRowArray();
}

public function serviceList(){
  return  $this->db->table('services')
  ->where('status','1')
  ->get()
  ->getResultArray();
}
// public function getTeamData(){
//   return $this->db->table('our_team')
//   ->get()
//   ->getResultArray();
// }

// public function getFaqData(){
//   return $this->db->table('faq')
//   ->where('status',1)
//   ->get()
//   ->getResultArray();
// }

// public function getTeamDataLimit(){
//   return $this->db->table('our_team')
//   ->limit(3)
//   ->get()
//   ->getResultArray();
// }


// public function getServicesWithCategories()
// {
//     $categoryBuilder = $this->db->table('servicecategories');
//     $categories = $categoryBuilder->where('status', 1)->get()->getResultArray();
//     foreach ($categories as &$category) {
//         $serviceBuilder = $this->db->table('services');
//         $services = $serviceBuilder->where('category_id', $category['id'])
//                                    ->where('status', 1)
//                                    ->limit(4)
//                                    ->get()
//                                    ->getResultArray();
        
//         $category['services'] = $services;
//     }

//     return $categories;
// }

// public function getPrivacy(){
//   return $this->db->table('term_privacy')
//   ->where('type','Privacy Policy')
//   ->get()
//   ->getRowArray();
// }

// public function getTerm(){
//   return $this->db->table('term_privacy')
//   ->where('type','Term & Services')
//   ->get()
//   ->getRowArray();
// }

public function getPortfolioData(): array
{
  return $this->db->table('portfolio')
  ->where('status', 1)
  ->orderBy('sort_order', 'ASC')
  ->get()->getResultArray();
}

public function getFaqsAll(): array
{
  return $this->db->table('faq')
  ->where('status', 1)
  ->get()->getResultArray();
}

public function getContactInfo(): ?array
{
  return $this->db->table('contact_us')
  ->get()->getRowArray() ?: null;
}

public function saveContactEnquiry(array $data): bool
{
  return $this->db->table('enquiry')->insert($data);
}

public function saveNewLetter($data){
  return $this->db->table('get_in_touch')
  ->insert($data);
}

public function savefaqEnquiry($data){
  return $this->db->table('enquiry')
  ->insert($data);
}

}

