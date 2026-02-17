<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Seeds website pages (via WebsitePageSeeder) then content pages (privacy, terms, etc.).
     */
    public function run(): void
    {
        $this->call(WebsitePageSeeder::class);

        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'is_default' => false,
                'content' => '<h2>Privacy Policy</h2>
<p>Your privacy is an important part of our relationship with you. Protecting your privacy is only part of our mission to provide a secure web environment. When using our site, including our services, your information will remain strictly confidential. Contributions made on our blog or on our forum are open to public view; so please do not post any personal information in your dealings with others. We accept no liability for those actions because it is your sole responsibility to adequate and safe post content on our site. We will not share, rent or share your information with third parties.</p>

<p>When you visit our site, we collect technical information about your computer and how you access our website and analyze this information such as Internet Protocol (IP) address of your computer, the operating system used by your computer, the browser (eg, Chrome, Firefox, Internet Explorer or other) your computer uses, the name of your Internet service provider (ISP), the Uniform Resource Locator (URL) of the website from which you come and the URL to which you go next and certain operating metrics such as the number of times you use our website. This general information can be used to help us better understand how our site is viewed and used. We may share this general information about our site with our business partners or the general public. For example, we may share the information on the number of daily unique visitors to our site with potential corporate partners or use them for advertising purposes. This information does contain any of your personal data that can be used to contact you or identify you.</p>

<p>When we place links or banners to other sites of our website, please note that we do not control this kind of content or practices or privacy policies of those sites. We do not endorse or assume no responsibility for the privacy policies or information collection practices of any other website other than managed sites Bylaa.</p>

<p>We use the highest security standard available to protect your identifiable information in transit to us. All data stored on our servers are protected by a secure firewall for the unauthorized use or activity can not take place. Although we make every effort to protect your personal information against loss, misuse or alteration by third parties, you should be aware that there is always a risk that low-intentioned manage to find a way to thwart our security system or that Internet transmissions could be intercepted.</p>

<p>We reserve the right, without notice, to change, modify, add or remove portions of our Privacy Policy at any time and from time to time. These changes will be posted publicly on our website. When you visit our website, you accept all the terms of our privacy policy. Your continued use of this website constitutes your continued agreement to these terms. If you do not agree with the terms of our privacy policy, you should cease using our website.</p>',
                'excerpt' => 'Learn how Bylaa protects your privacy and handles your personal information.',
                'meta_title' => 'Privacy Policy - Bylaa',
                'meta_description' => 'Bylaa\'s Privacy Policy explains how we collect, use, and protect your personal information.',
                'meta_keywords' => 'privacy policy, data protection, user privacy, Bylaa',
                'is_active' => true,
                'is_published' => true,
                'sort_order' => 1,
                'published_at' => now(),
            ],
            [
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
                'is_default' => false,
                'content' => '<h2>Definitions</h2>
<p>Each of the terms mentioned below have in these Conditions of Sale Bylaa Service (hereinafter the "Conditions") the following meanings:</p>

<p><strong>Announcement</strong>: refers to all the elements and data (visual, textual, sound, photographs, drawings), presented by an Advertiser editorial under his sole responsibility, in order to buy, rent or sell a product or service and broadcast on the Website and Mobile Site.</p>

<p><strong>Advertiser</strong>: means any natural or legal person, a major, established in UAE, holds an account and having submitted an announcement, from it, on the Website. Any Advertiser must be connected to the Personal Account for deposit and or manage its listings. Add first deposit automatically entails the establishment of a Personal Account to the Advertiser.</p>

<p><strong>Personal Account</strong>: refers to the free space than any Advertiser must create and which it should connect from the Website to disseminate, manage and view its listings.</p>

<p><strong>Bylaa</strong>: means the company that publishes and operates the Website and Mobile Site Bylaa, registered at the Trade and Companies Register of Dubai under the number [Registration Number] whose registered office is at X23W+CPP - Jabal Ali Industrial Second - Dubai - United Arab Emirates.</p>

<p><strong>Customer Service</strong>: Bylaa means the department to which the Advertiser may obtain further information. This service can be contacted via email by clicking the link on the Website and Mobile Site.</p>

<p><strong>Bylaa Service</strong>: Bylaa means the services made available to Users and Advertisers on the Website and Mobile Site.</p>

<p><strong>Website</strong>: means the website operated by Bylaa accessed mainly from the URL https://bylaa.com and allowing Users and Advertisers to access the Service via internet Bylaa.</p>

<p><strong>Mobile Site</strong>: is the mobile site operated by Bylaa accessible from the URL https://bylaa.com and allowing Users and Advertisers to access via their mobile phone service Bylaa.</p>

<p><strong>User</strong>: any visitor with access to Bylaa Service via the Website and Mobile Site and Consultant Service Bylaa accessible from different media.</p>

<h2>Subject</h2>
<p>These Terms and Conditions Of Use establish the contractual conditions applicable to any subscription by an Advertiser connected to its Personal Account from the Website and Mobile Site.</p>

<h2>Acceptance</h2>
<p>Any use of the website by an Advertiser is full acceptance of the current Terms.</p>

<h2>Responsibility</h2>
<p>Responsibility for Bylaa can not be held liable for non-performance or improper performance of due control, either because of the Advertiser, or a case of major force.</p>

<h2>Modification of these terms</h2>
<p>Bylaa reserves the right, at any time, to modify all or part of the Terms and Conditions.</p>
<p>Advertisers are advised to consult the Terms to be aware of the changes.</p>

<h2>Miscellaneous</h2>
<p>If part of the Terms should be illegal, invalid or unenforceable for any reason whatsoever, the provisions in question would be deemed unwritten, without questioning the validity of the remaining provisions will continue to apply between Advertisers and Bylaa.</p>
<p>Any complaints should be addressed to Customer Service Bylaa.</p>',
                'excerpt' => 'Read Bylaa\'s terms and conditions for using our classified website.',
                'meta_title' => 'Terms and Conditions - Bylaa',
                'meta_description' => 'Terms and conditions for using Bylaa classified website.',
                'meta_keywords' => 'terms and conditions, user agreement, Bylaa terms',
                'is_active' => true,
                'is_published' => true,
                'sort_order' => 2,
                'published_at' => now(),
            ],
            [
                'title' => 'Anti Scam',
                'slug' => 'anti-scam',
                'is_default' => false,
                'content' => '<h2>Protect yourself against Internet fraud!</h2>
<p>The vast majority of listings are posted by honest people and trust. So you can do excellent business. Despite this, it is important to follow a few common sense rules following to prevent any attempt to scam.</p>

<h2>Our advices</h2>
<ul>
<li>Doing business with people you can meet in person.</li>
<li>Never send money by Western Union, MoneyGram or other anonymous payment systems.</li>
<li>Never send money or products abroad.</li>
<li>Do not accept checks.</li>
<li>Ask about the person you\'re dealing with another confirming source name, address and telephone number.</li>
<li>Keep copies of all correspondence (emails, listings, letters, etc.) and details of the person.</li>
<li>If a deal seems too good to be true, there is every chance that this is the case. Refrain.</li>
</ul>

<h2>Recognize attempted scam</h2>
<p>The majority of scams have one or more of these characteristics:</p>
<ul>
<li>The person is abroad or traveling abroad.</li>
<li>The person refuses to meet you in person.</li>
<li>Payment is made through Western Union, Money Gram or check.</li>
<li>The messages are in broken language (English or French or ...).</li>
<li>The texts seem to be copied and pasted.</li>
<li>The deal seems to be too good to be true.</li>
</ul>',
                'excerpt' => 'Learn how to protect yourself from scams and fraudulent activities on Bylaa.',
                'meta_title' => 'Anti Scam - Bylaa',
                'meta_description' => 'Anti-scam guidelines and tips to protect yourself on Bylaa.',
                'meta_keywords' => 'anti scam, fraud prevention, safety tips, Bylaa security',
                'is_active' => true,
                'is_published' => true,
                'sort_order' => 3,
                'published_at' => now(),
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'is_default' => false,
                'content' => '<h2>Contact Us</h2>
<p>We\'d love to hear from you! Get in touch with us using any of the methods below.</p>

<h3>Our Location</h3>
<p><strong>Address:</strong><br>
X23W+CPP - Jabal Ali Industrial Second<br>
Dubai - United Arab Emirates</p>

<h3>Contact Information</h3>
<p><strong>Phone:</strong> +987-654-3210<br>
<strong>Email:</strong> info@bylaa.com</p>

<h3>Business Hours</h3>
<p>Monday - Friday: 9:00 AM - 6:00 PM (GST)<br>
Saturday: 10:00 AM - 4:00 PM (GST)<br>
Sunday: Closed</p>

<h3>Get in Touch</h3>
<p>Whether you have a question about our services, need support, or want to provide feedback, we\'re here to help. Fill out the contact form below or reach out to us directly.</p>

<h3>Follow Us</h3>
<p>Stay connected with us on social media:</p>
<ul>
<li>Facebook</li>
<li>Twitter (X)</li>
<li>Instagram</li>
<li>LinkedIn</li>
</ul>

<h3>Support</h3>
<p>For technical support or account-related issues, please email support@bylaa.com or use our support ticket system.</p>

<h3>Media Inquiries</h3>
<p>For media inquiries and press releases, please contact media@bylaa.com</p>',
                'excerpt' => 'Contact Bylaa for support, inquiries, or feedback.',
                'meta_title' => 'Contact Us - Bylaa',
                'meta_description' => 'Get in touch with Bylaa. Contact information and support details.',
                'meta_keywords' => 'contact Bylaa, support, customer service, Bylaa contact',
                'is_active' => true,
                'is_published' => true,
                'sort_order' => 4,
                'published_at' => now(),
            ],
        ];

        foreach ($pages as $pageData) {
            Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}

