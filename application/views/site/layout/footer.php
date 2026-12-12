 <!--/ Footer start-->
 <footer class="bg-gray-100">
     <div
         class="w-full max-w-screen-lg xl:max-w-screen-xl px-4 xl:px-12 mx-auto grid grid-cols-12 gap-x-4 gap-y-7 lg:gap-4 py-10 md:py-20">

         <div class="col-span-12 sm:col-span-6 lg:col-span-4 space-y-7">
             <h4 class="text-xl xl:text-2xl font-medium text-gray-900 ">Contact Us</h4>
             <div class="flex flex-col items-start w-full font-medium max-w-xs gap-4">
                 <address class=" inline-flex space-x-2 not-italic text-gray-500 items-start ">
                     <svg class="w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                             d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                     </svg>
                     <span><?php echo get_settings('contact_us_address'); ?></span>
                 </address>

                 <a href="tel:<?php echo get_settings('contact_us_phone'); ?>"
                     class="text-gray-500 hover:text-secondary  hidden space-x-3"><svg viewBox="0 0 14.47 14.5"
                         fill="currentColor" class="w-3.5">
                         <path
                             d="M1113.73,68.517a0.431,0.431,0,0,1-.05,0,0.559,0.559,0,0,1-.56-0.515,5.656,5.656,0,0,0-5.13-5.125,0.566,0.566,0,0,1,.1-1.128,6.839,6.839,0,0,1,6.16,6.151A0.571,0.571,0,0,1,1113.73,68.517Zm-5.5-2.145a2.281,2.281,0,0,1,1.39,1.431,0.566,0.566,0,0,1-.35.716,0.557,0.557,0,0,1-.18.029,0.568,0.568,0,0,1-.54-0.387,1.135,1.135,0,0,0-.7-0.721A0.567,0.567,0,0,1,1108.23,66.372Zm-0.11-2.348a4.55,4.55,0,0,1,3.85,3.85,0.562,0.562,0,0,1-.48.641,0.451,0.451,0,0,1-.08.006,0.564,0.564,0,0,1-.56-0.486,3.419,3.419,0,0,0-2.89-2.889A0.566,0.566,0,0,1,1108.12,64.024Zm-2.95,2.724a4.5,4.5,0,0,0-.76.374c-0.53.537-.86,1.411,1.11,3.387A4.281,4.281,0,0,0,1107.95,72a1.35,1.35,0,0,0,.96-0.44,4.83,4.83,0,0,0,.35-0.725,2.077,2.077,0,0,1,3.38-.7l0.98,0.952s0.01,0,.01.007a2.1,2.1,0,0,1,.61,1.4,2.074,2.074,0,0,1-.49,1.449c-0.15.18-.31,0.356-0.47,0.523a5.78,5.78,0,0,1-4.16,1.777c-5.81-.043-12.62-8.509-7.65-13.486,0.18-.18.37-0.353,0.56-0.514a2.12,2.12,0,0,1,2.86.121v0.007l0.96,1A2.076,2.076,0,0,1,1105.17,66.747Zm-0.12-2.577c-0.01,0-.01,0-0.01-0.007l-0.96-.995a0.973,0.973,0,0,0-1.32-.05,5.622,5.622,0,0,0-.48.44c-2.65,2.693-1.19,6.371,1.36,8.89,2.52,2.512,6.19,3.885,8.84,1.225a5.363,5.363,0,0,0,.4-0.448,0.972,0.972,0,0,0-.05-1.321l-0.98-.952c-0.01,0-.01,0-0.01-0.006a0.935,0.935,0,0,0-1.53.313,4.3,4.3,0,0,1-.58,1.086,2.476,2.476,0,0,1-1.78.789,5.1,5.1,0,0,1-3.23-1.826c-1.29-1.236-2.78-3.343-1.1-5a4.575,4.575,0,0,1,1.12-.608A0.941,0.941,0,0,0,1105.05,64.17Z"
                             transform="translate(-1099.78 -61.75)"></path>
                     </svg>
                     <span><?php echo get_settings('contact_us_phone'); ?></span>
                 </a>



                 <a href="mailto:help@rakma.org" class="text-gray-500 hover:text-secondary inline-flex space-x-3"><svg
                         viewBox="0 0 17.62 13.875" fill="currentColor" class="w-4">
                         <path
                             d="M1252.69,76.43h-9.38a4.126,4.126,0,0,1-4.13-4.117V66.687a4.126,4.126,0,0,1,4.13-4.117h9.38a4.133,4.133,0,0,1,4.13,4.117v5.626A4.133,4.133,0,0,1,1252.69,76.43Zm2.75-9.743a2.748,2.748,0,0,0-2.75-2.744h-9.38a2.748,2.748,0,0,0-2.75,2.744v5.626a2.748,2.748,0,0,0,2.75,2.744h9.38a2.748,2.748,0,0,0,2.75-2.744V66.687Zm-4.92,4.028a4.152,4.152,0,0,1-5.01,0v0l-3.31-2.556a0.687,0.687,0,0,1-.12-0.963,0.7,0.7,0,0,1,.97-0.121l3.3,2.554a2.772,2.772,0,0,0,3.34,0l3.4-2.59a0.7,0.7,0,0,1,.97.129,0.687,0.687,0,0,1-.13.962Z"
                             transform="translate(-1239.19 -62.563)"></path>
                     </svg>
                     <span><?php echo get_settings('contact_us_email'); ?></span>

                 </a>
             </div>
             <div class="relative flex gap-1  ">
                 <!-- Instagram -->
                 <a href="<?php echo get_settings('insatgram'); ?>"
                     class="flex items-center justify-center bg-secondary w-12 h-12 rounded text-white hover:bg-gray-600">
                     <svg viewBox="0 0 128 128" fill="currentColor" class="w-7">
                         <path
                             d="M83,23a22,22,0,0,1,22,22V83a22,22,0,0,1-22,22H45A22,22,0,0,1,23,83V45A22,22,0,0,1,45,23H83m0-8H45A30.09,30.09,0,0,0,15,45V83a30.09,30.09,0,0,0,30,30H83a30.09,30.09,0,0,0,30-30V45A30.09,30.09,0,0,0,83,15Z">
                         </path>
                         <path class="cls-1" d="M90.14,32a5.73,5.73,0,1,0,5.73,5.73A5.73,5.73,0,0,0,90.14,32Z"></path>
                         <path
                             d="M64.27,46.47A17.68,17.68,0,1,1,46.6,64.14,17.7,17.7,0,0,1,64.27,46.47m0-8A25.68,25.68,0,1,0,90,64.14,25.68,25.68,0,0,0,64.27,38.47Z">
                         </path>
                     </svg>
                 </a>

                 <!-- Facebook -->
                 <a href="<?php echo get_settings('facebook'); ?>"
                     class="flex items-center justify-center bg-blues w-12 h-12 rounded text-white hover:bg-gray-600">
                     <svg viewBox="0 0 128 128" fill="currentColor" class="w-7">
                         <path d="M76.5,117.3H50.4v-42H33.9V50.1h16.6V38.3c0-0.9,0-11.3,7.7-19.2c5.4-5.6,13.2-8.4,23.1-8.4
         c4.1,0.1,8.2,0.4,12.2,1l2.8,0.4v22.9H85.4c-2.9,0.1-6.2,0.5-7.2,0.9c-0.1,0.1-0.2,0.2-0.3,0.3c-1,0.8-1.4,1.3-1.4,1.9v11.9h19.1
         l-2.7,25.1H76.5V117.3z M56.9,110.8H70v-42h17l1.3-12.1H70V38.3c0-3.8,2.5-5.9,3.7-6.9c0.1-0.1,0.2-0.2,0.3-0.3l0.1-0.1
         c1.6-1.4,5.4-2.2,11.2-2.3l4.3,0V17.8c-2.8-0.3-5.7-0.5-8.5-0.6c-8,0-14.2,2.2-18.4,6.4c-5.9,6.1-5.8,14.4-5.8,14.5l0,0.1v18.4H40.4
         v12.1h16.6V110.8z"></path>
                     </svg>

                 </a>

                 <!-- Twitter -->
                 <a href="<?php echo get_settings('twitter'); ?>"
                     class="flex items-center justify-center bg-black w-12 h-12 rounded text-white hover:bg-gray-600">

                     <svg x viewBox="0 0 32 32" fill="currentColor" class="w-7">
                         <path
                             d="M 4.0175781 4 L 13.091797 17.609375 L 4.3359375 28 L 6.9511719 28 L 14.246094 19.34375 L 20.017578 28 L 20.552734 28 L 28.015625 28 L 18.712891 14.042969 L 27.175781 4 L 24.560547 4 L 17.558594 12.310547 L 12.017578 4 L 4.0175781 4 z M 7.7558594 6 L 10.947266 6 L 24.279297 26 L 21.087891 26 L 7.7558594 6 z">
                         </path>
                     </svg>
                 </a>

                 <!-- Whatsapp -->
                 <a href="<?php echo get_settings('whatsapp'); ?>"
                     class="flex items-center justify-center bg-primary w-12 h-12 rounded text-white hover:bg-gray-600">
                     <svg viewBox="0 0 56.693 56.693" fill="currentColor" class="w-6">
                         <path
                             d="M46.3802,10.7138c-4.6512-4.6565-10.8365-7.222-17.4266-7.2247c-13.5785,0-24.63,11.0506-24.6353,24.6333   c-0.0019,4.342,1.1325,8.58,3.2884,12.3159l-3.495,12.7657l13.0595-3.4257c3.5982,1.9626,7.6495,2.9971,11.7726,2.9985h0.01   c0.0008,0-0.0006,0,0.0002,0c13.5771,0,24.6293-11.0517,24.635-24.6347C53.5914,21.5595,51.0313,15.3701,46.3802,10.7138z    M28.9537,48.6163h-0.0083c-3.674-0.0014-7.2777-0.9886-10.4215-2.8541l-0.7476-0.4437l-7.7497,2.0328l2.0686-7.5558   l-0.4869-0.7748c-2.0496-3.26-3.1321-7.028-3.1305-10.8969c0.0044-11.2894,9.19-20.474,20.4842-20.474   c5.469,0.0017,10.6101,2.1344,14.476,6.0047c3.8658,3.8703,5.9936,9.0148,5.9914,14.4859   C49.4248,39.4307,40.2395,48.6163,28.9537,48.6163z">
                         </path>
                         <path
                             d="M40.1851,33.281c-0.6155-0.3081-3.6419-1.797-4.2061-2.0026c-0.5642-0.2054-0.9746-0.3081-1.3849,0.3081   c-0.4103,0.6161-1.59,2.0027-1.9491,2.4136c-0.359,0.4106-0.7182,0.4623-1.3336,0.1539c-0.6155-0.3081-2.5989-0.958-4.95-3.0551   c-1.83-1.6323-3.0653-3.6479-3.4245-4.2643c-0.359-0.6161-0.0382-0.9492,0.27-1.2562c0.2769-0.2759,0.6156-0.7189,0.9234-1.0784   c0.3077-0.3593,0.4103-0.6163,0.6155-1.0268c0.2052-0.4109,0.1027-0.7704-0.0513-1.0784   c-0.1539-0.3081-1.3849-3.3379-1.8978-4.5706c-0.4998-1.2001-1.0072-1.0375-1.3851-1.0566   c-0.3585-0.0179-0.7694-0.0216-1.1797-0.0216s-1.0773,0.1541-1.6414,0.7702c-0.5642,0.6163-2.1545,2.1056-2.1545,5.1351   c0,3.0299,2.2057,5.9569,2.5135,6.3676c0.3077,0.411,4.3405,6.6282,10.5153,9.2945c1.4686,0.6343,2.6152,1.013,3.5091,1.2966   c1.4746,0.4686,2.8165,0.4024,3.8771,0.2439c1.1827-0.1767,3.6419-1.489,4.1548-2.9267c0.513-1.438,0.513-2.6706,0.359-2.9272   C41.211,33.7433,40.8006,33.5892,40.1851,33.281z">
                         </path>
                     </svg>
                 </a>
             </div>
         </div>



         <div class="col-span-12 sm:col-span-6 lg:col-span-8 space-y-7">
             <h4 class="text-xl xl:text-2xl font-medium text-gray-900 ">Quick Links</h4>
             <div class="grid grid-cols-2 gap-3 w-full font-medium">
                 <ul class="uppercase space-y-3 text-sm font-semibold">
                     <li><a href="<?php echo base_url(); ?>" class="text-gray-500 hover:text-secondary">Home</a></li>
                     <li><a href="<?php echo base_url('page/about') ?>" class="text-gray-500 hover:text-secondary">About
                             us</a></li>
                     <li><a href="<?php echo base_url('/page/executives'); ?>"
                             class="text-gray-500 hover:text-secondary">Executive</a></li>
                     <li><a href="<?php echo base_url('/welfare/welfarelist') ?>"
                             class="text-gray-500 hover:text-secondary">Social Welfare</a></li>
                     <li><a href="<?php echo base_url('/news/newslist') ?>"
                             class="text-gray-500 hover:text-secondary">News</a></li>
                     <li><a href="<?php echo base_url('/event/eventlist') ?>"
                             class="text-gray-500 hover:text-secondary">Events</a></li>
                     <li><a href="<?php echo base_url('/page/contact') ?>"
                             class="text-gray-500 hover:text-secondary">Contact us</a></li>
                     <li><a href="<?php echo base_url('page/gallery') ?>"
                             class="text-gray-500 hover:text-secondary">Gallery</a></li>
                 </ul>
                 <ul class="uppercase space-y-3 text-sm font-semibold">
                     <li><a href="<?php echo base_url('/register'); ?>"
                             class="text-gray-500 hover:text-secondary">Membership</a></li>
                     <li><a href="<?php echo base_url('/page/membershiprenew'); ?>"
                             class="text-gray-500 hover:text-secondary">Renew Membership</a></li>
                     <li><a href="<?php echo base_url('/page/membershipupgrade'); ?>"
                             class="text-gray-500 hover:text-secondary">Upgrade Membership</a></li>
                     <li><a href="<?php echo base_url('/page/membershipupdate'); ?>"
                             class="text-gray-500 hover:text-secondary">Update Member Details</a></li>
                     <!-- <li><a href="<?php echo base_url('/page/mahasamitijoin'); ?>"  class="text-gray-500 hover:text-secondary" >Mahasamiti Form</a></li> -->
                     <li><a href="<?php echo base_url('/page/ourmember'); ?>"
                             class="text-gray-500 hover:text-secondary">Members List</a></li>
                     <li><a href="<?php echo base_url('/page/permanentmember'); ?>"
                             class="text-gray-500 hover:text-secondary">Permanent Members List</a></li>
                     <li><a href="<?php echo base_url('/page/pdflist'); ?>"
                             class="text-gray-500 hover:text-secondary">Members PDF List</a></li>
                     <!-- <li><a href="<?php echo base_url('/page/mahasamitimember'); ?>"
                             class="text-gray-500 hover:text-secondary">Mahasamiti Applicant List</a></li> -->
                     <li><a href="<?php echo base_url('/page/downloads'); ?>" class="text-gray-500 hover:text-secondary">Downloads</a></li>
                     <li><a href="<?php echo base_url('/page//privacypolicy'); ?>"
                             class="text-gray-500 hover:text-secondary">Privacy Policy</a></li>
                     <li><a href="<?php echo base_url('/page/termsconditions'); ?>"
                             class="text-gray-500 hover:text-secondary">Terms & Conditions</a></li>
                     <li><a href="<?php echo base_url('/page/refundpolicy'); ?>"
                             class="text-gray-500 hover:text-secondary">Refund & Cancellation Policy</a></li>
                     <li><a href="javascript:void(0)" class="text-gray-500 hover:text-secondary">Our Constitution</a>
                     </li>
                 </ul>
             </div>
         </div>

         <div class="col-span-12 lg:col-span-3 space-y-4 lg:space-y-7 max-w-sm hidden">
             <h4 class="text-xl xl:text-2xl font-medium text-gray-900 ">Join our Newsletter</h4>

             <p class="font-medium text-gray-500 line-clamp-2">Join Our newsletter to get our updates for events and
                 news</p>


             <div class=" mx-auto mt-10">

                 <form action="">
                     <div class="relative w-full ">
                         <input type="text"
                             class="border border-gray-400 bg-gray-100 rounded py-3 pl-4 outline-none ring-0 focus:ring-0 focus:outline-none focus:border-secondary focus:placeholder-secondary focus:text-secondary w-full pr-12"
                             placeholder="Enter your email">
                         <button
                             class="absolute top-0 right-0 rounded-r w-12 items-center justify-center flex inset-y-0 bg-primary text-white cursor-pointer  focus:outline-none hover:bg-secondary">

                             <svg class="w-5" viewBox="0 0 21 21" fill="currentColor">
                                 <path
                                     d="M1370.95,4501.86l-2.44,14.38a3.3,3.3,0,0,1-5.09,2.2l-4.4-2.93a0.818,0.818,0,1,1,.91-1.36l4.4,2.93a1.675,1.675,0,0,0,2.57-1.11l2.44-14.39a1.669,1.669,0,0,0-2.33-1.79l-14.39,6.43a1.647,1.647,0,0,0-.98,1.38,1.629,1.629,0,0,0,.74,1.52l2.01,1.34a0.822,0.822,0,0,1-.91,1.37l-2.01-1.34a3.314,3.314,0,0,1,.48-5.77l14.39-6.43A3.3,3.3,0,0,1,1370.95,4501.86Zm-6.43,1.75a0.817,0.817,0,1,1,1.15,1.16l-7.71,7.64a2.785,2.785,0,0,0-.83,1.98v3.79a0.82,0.82,0,1,1-1.64,0v-3.79a4.453,4.453,0,0,1,1.31-3.14Z"
                                     transform="translate(-1350 -4498)" />
                             </svg> </button>
                     </div>

                 </form>

             </div>
         </div>
     </div>

     <!-- Footer bottom -->
     <div class="bg-primary">
         <div class="max-w-screen-lg xl:max-w-screen-xl px-4 xl:px-12 mx-auto flex items-center">
             <p class="text-sm font-normal text-white ml-0 mr-auto">Copyright &copy; <?php echo date('Y'); ?> RAKMA.</p>
             <div class="overflow-hidden w-64 relative wellfundf border-r-4 border-white ml-auto mr-0">
                 <a href="<?php echo base_url('/page/welfarefund'); ?>"
                     class="absolute z-10 uppercase inset-0 flex justify-center items-center font-bold text-white tracking-wider"><span
                         class="pl-2 inline-flex text-sm sm:text-base">Welfare Fund</span></a>
                 <span
                     class="wellfundf-bg transform -skew-x-12 bg-secondary relative ml-auto -mr-3 block border-l-4 border-white w-full h-14"></span>
             </div>
         </div>
     </div>
 </footer>
 <!--/ Footer end-->
 </div>

 <script src="https://unpkg.com/swiper@6.8.4/swiper-bundle.min.js"></script>
 <script src="<?php echo base_url('assets/site'); ?>/src/dist/js/alpine.js"></script>
 <script src="<?php echo base_url('assets/site'); ?>/src/dist/js/cropbox-min.js"></script>


 </body>

 </html>