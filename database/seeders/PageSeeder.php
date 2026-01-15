<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => '<h2>Privacy Policy</h2>
<p>At Bylaa, we are committed to protecting your privacy and providing a secure web environment. This Privacy Policy explains how we collect, use, and safeguard your information when you use our website.</p>

<h3>Information We Collect</h3>
<p>We collect technical information including your IP address, operating system, browser type, Internet Service Provider (ISP), URLs visited, and usage metrics to understand how our site is being used and to improve user experience.</p>

<h3>Public Information</h3>
<p>Please note that any information you share on blogs or forums is public and visible to all users. You are responsible for the content you post.</p>

<h3>Confidentiality</h3>
<p>We do not share, rent, or sell your personal information to third parties. Your information is kept confidential and secure.</p>

<h3>Business Partners</h3>
<p>We may share general, non-personally identifiable information with our business partners for advertising and marketing purposes. This information does not include any personal details that could identify you.</p>

<h3>Third-Party Links</h3>
<p>Our website may contain links to third-party websites. We do not control the privacy practices of these external sites and are not responsible for their privacy policies. We encourage you to review the privacy policies of any third-party sites you visit.</p>

<h3>Security</h3>
<p>We use high security standards to protect your information. However, please be aware that no method of transmission over the Internet is 100% secure. While we strive to protect your personal information, we cannot guarantee absolute security.</p>

<h3>Changes to Privacy Policy</h3>
<p>We reserve the right to change, modify, or remove portions of this Privacy Policy at any time. Any changes will be posted on this page, and your continued use of the website constitutes your acceptance of the updated terms.</p>

<h3>Your Consent</h3>
<p>By using our website, you consent to the collection and use of information as described in this Privacy Policy. If you do not agree with this policy, please do not use our website.</p>',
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
                'content' => '<h2>Terms and Conditions</h2>
<p>Welcome to Bylaa. By accessing and using this website, you accept and agree to be bound by the following terms and conditions.</p>

<h3>Use of Website</h3>
<p>You agree to use this website only for lawful purposes and in a way that does not infringe the rights of others or restrict their use of the website.</p>

<h3>User Accounts</h3>
<p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>

<h3>Content and Postings</h3>
<p>You are solely responsible for the content you post on Bylaa. You agree not to post any content that is illegal, harmful, threatening, abusive, or violates any third-party rights.</p>

<h3>Prohibited Activities</h3>
<p>The following activities are strictly prohibited:</p>
<ul>
<li>Posting false, misleading, or fraudulent information</li>
<li>Spamming or sending unsolicited messages</li>
<li>Violating any applicable laws or regulations</li>
<li>Infringing on intellectual property rights</li>
<li>Harassing or threatening other users</li>
</ul>

<h3>Intellectual Property</h3>
<p>All content on this website, including text, graphics, logos, and software, is the property of Bylaa or its content suppliers and is protected by copyright and trademark laws.</p>

<h3>Limitation of Liability</h3>
<p>Bylaa shall not be liable for any indirect, incidental, special, or consequential damages arising from your use of the website.</p>

<h3>Modifications</h3>
<p>We reserve the right to modify these terms at any time. Your continued use of the website after changes constitutes acceptance of the new terms.</p>

<h3>Termination</h3>
<p>We reserve the right to terminate or suspend your account and access to the website at our sole discretion, without prior notice, for any violation of these terms.</p>',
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
                'content' => '<h2>Anti Scam Guidelines</h2>
<p>At Bylaa, we are committed to providing a safe and trustworthy platform for buying, selling, and renting. We take scams and fraudulent activities very seriously.</p>

<h3>How to Protect Yourself</h3>
<p>Follow these guidelines to protect yourself from scams:</p>

<h4>1. Verify the Seller</h4>
<ul>
<li>Check the seller\'s profile and ratings</li>
<li>Look for verified badges or account status</li>
<li>Review their posting history</li>
</ul>

<h4>2. Meet in Person</h4>
<ul>
<li>Always meet in a public, safe location</li>
<li>Bring a friend or family member when possible</li>
<li>Inspect items thoroughly before payment</li>
</ul>

<h4>3. Payment Safety</h4>
<ul>
<li>Never send money via wire transfer or gift cards</li>
<li>Use secure payment methods</li>
<li>Be cautious of requests for advance payments</li>
<li>Keep records of all transactions</li>
</ul>

<h4>4. Red Flags to Watch For</h4>
<ul>
<li>Prices that seem too good to be true</li>
<li>Requests for personal financial information</li>
<li>Pressure to act quickly</li>
<li>Refusal to meet in person</li>
<li>Requests for payment outside the platform</li>
</ul>

<h3>Report Suspicious Activity</h3>
<p>If you encounter a suspicious listing or user, please report it immediately:</p>
<ul>
<li>Click the "Report" button on the listing</li>
<li>Contact our support team</li>
<li>Provide as much detail as possible</li>
</ul>

<h3>What We Do</h3>
<p>We actively monitor the platform for fraudulent activity and take immediate action against scammers, including:</p>
<ul>
<li>Removing fraudulent listings</li>
<li>Suspending or banning accounts</li>
<li>Working with law enforcement when necessary</li>
</ul>

<h3>Stay Informed</h3>
<p>Stay updated on the latest scam tactics and how to protect yourself. We regularly update our security measures and guidelines.</p>

<h3>Contact Us</h3>
<p>If you believe you have been scammed, contact us immediately at info@bylaa.com or call +987-654-3210.</p>',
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
