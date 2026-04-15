<script setup lang="ts">
import { asset } from '@/lib/utils'
const infoContent = {
  buttonText: 'Post Free AD',
  mainParagraph: 'Bylaa offers free user-to-user classified ads in all major cities in the United Arab Emirates. You can post an ad at no cost and browse through the huge selection of free classifieds on Bylaa!',
  sections: [
    {
      title: 'Are You Looking for Something?',
      content: 'Many things in life work best locally. If you are for example searching online for a used car or a babysitter, local offers in your vicinity are often the best solution for your needs. This is why Locanto offers a local marketplace instead of nationwide classifieds. Start a new career with our job exchange, buy a car in the used cars category, or find a new home in the property classifieds. The Personals, Community, Buy & Sell, and Services categories may also hold an offer that you probably can’t resist.'
    },
    {
      title: 'Would You Like to Post a Classified Ad?',
      content: 'It’s very easy to post an ad on Locanto and works just like the ads in the local newspaper. Your advantage at Locanto is that your ad will reach a much larger audience. What makes it even more interesting is that you can upload pictures or add a link to your website. To post a free classified ad now, simply choose your city or click the link below.'
    }
  ]
}
</script>

<template>
 <div class="relative pt-20 pb-20">
     <!-- Centered button on top of the border  -->
  <!-- <div class="flex justify-center">
    <button
      class="flex items-center gap-2 bgc-post-ad-btn  px-20 py-2 text-white font-semibold text-xl hover:bgc-post-ad-btn rounded-t transition-colors"
    >
    <img :src="asset('web/images/post-btn.png')" />
      <span>{{ infoContent.buttonText }}</span>
    </button>
  </div> -->

    <!-- Main content box with light grey background and top border -->
    <div class="bgc-lighter-gray rounded-md py-5 px-8  ">

      <!-- Content inside the box -->
      <div class="">
        <!-- Main paragraph -->
        <p class=" lg:w-3xl text-pcity text-xsmall xxl:text-nsmall pt-3 leading-relaxed">
          {{ infoContent.mainParagraph }}
        </p>

        <!-- Two main sections -->
        <div class="grid md:grid-cols-2 gap-10 py-3">
          <!-- Left section -->
          <div v-for="(section, index) in infoContent.sections" :key="index">
            <h3 class="text-normal xxl:text-large font-medium text-bgc-nav mb-4">
              {{ section.title }}
            </h3>
            <p class=" text-pcity text-xsmall xxl:text-nsmall leading-relaxed">
              {{ section.content }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
