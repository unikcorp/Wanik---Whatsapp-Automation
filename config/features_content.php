<?php

/**
 * Hardcoded replacement for the old admin "Features" CMS section.
 * get_features() (app/Autoload/functions.php) reads this array directly
 * instead of querying feature-type posts from the database.
 *
 * To change any feature's text, edit the values below. To change an image,
 * upload the file wherever you like under public/ and update the path here.
 */

return [
    [
        'slug' => 'template-messaging',
        'title' => 'Template messaging',
        'featured' => true,
        'status' => true,
        'preview_image' => 'uploads/23/03/1678143851hf9IuC24SAhOJ1dLId94.png',
        'banner_image' => 'assets/frontend/img/features/feature3.jpeg',
        'excerpt' => 'Create multistage campaigns in just a few clicks and plan your campaigns ahead of time with pre-built templates',
        'main_description' => 'Create multistage campaigns in just a few clicks and plan your campaigns ahead of time with pre-built templates Adapt customer journeys based on real-time events. such as purchases, browses, or any event unique to your customers Seamlessly integrate with marketing tools and CRMs like Clevertap and Moengage to send tailored campaigns',
    ],
    [
        'slug' => 'actions-buttons',
        'title' => 'Actions buttons',
        'featured' => true,
        'status' => true,
        'preview_image' => 'uploads/23/03/1678144536donXXxCjluUjy3vZEjEO.png',
        'banner_image' => 'assets/frontend/img/features/feature4.jpeg',
        'excerpt' => 'WhatsApp lets you add buttons to message templates. There are two types of buttons: Quick replies and Call to action buttons. These buttons open up many opportunities for businesses worldwide to engage with their customers on WhatsApp, one of the most popular messaging applications.',
        'main_description' => 'WhatsApp lets you add buttons to message templates. There are two types of buttons: Quick replies and Call to action buttons. These buttons open up many opportunities for businesses worldwide to engage with their customers on WhatsApp, one of the most popular messaging applications. Quick replies let businesses define buttons that users can tap to respond. When a Quick reply is tapped, a message containing the button text is sent in the conversation. Call to action buttons trigger a phone call or open a website when tapped. Please note that at this time, WhatsApp does not support deeplinks. To use buttons, you need to submit them as part of a message template to WhatsApp. Once approved, templates containing buttons can be sent by sending the message text in your API request.',
    ],
    [
        'slug' => 'auto-responder-bot',
        'title' => 'Auto Responder (BOT)',
        'featured' => true,
        'status' => true,
        'preview_image' => 'uploads/23/03/1678145544w3aon4jCrAciwsSaTXCo.png',
        'banner_image' => 'uploads/23/03/1678178152NI8xZNWqa96WzC13Aytg.gif',
        'excerpt' => "If you are looking for how to set auto-reply in WhatsApp business and WhatsApp auto-reply message sample, you are at the right place. In this post, we'll help you understand the nitty-gritty of WhatsApp Chatbots. To start off with, let's talk about how auto-response for WhatsApp works.",
        'main_description' => "Why do you need the WhatsApp auto-reply feature?\r\nIt is obvious that auto-reply is an essential feature for every kind of business.\r\n\r\nBut why? Let us elaborate.\r\n\r\nInstant messaging, in its essence, is meant to be immediate at all times. WhatsApp as a platform has more than 2 billion users available and active at varied times.\r\nBusinesses move to WhatsApp to take advantage of this very fact, but unfortunately, this isn't always possible due to reasons like limited working hours and a shortage of human resources.\r\n\r\nThis is where WhatsApp Auto-replies come in.\r\n\r\nWith auto-replies, you can always be available to greet and respond to customers even outside your working hours. This allows you to:\r\n\r\nBe available to your customers 24/7\r\nMake a strong impression on new customers by greeting them with a customised welcome message.\r\nInform your customers about your available hours and set a response time expectation.\r\nCollect customer data using a pre-chat survey quiz or through AI automated conversations\r\nThis increases customer satisfaction and gives your business an upper hand against competitors. WhatsApp auto replies make life much easier for all growing businesses.",
    ],
    [
        'slug' => 'schedule-message',
        'title' => 'Schedule message',
        'featured' => false,
        'status' => true,
        'preview_image' => 'uploads/23/03/1678176166I16bhCDLteYzyEXmiydB.png',
        'banner_image' => 'uploads/23/03/16781761667IC0JxTR0A4nDQ3pPkPn.webp',
        'excerpt' => 'WhatsApp users can schedule posts on the app to plan and send text, photos or videos. The posts can be scheduled for WhatsApp business or to send wishes on birthdays and festivals.',
        'main_description' => "With 2 billion+ active users, WhatsApp is the most widely used communication app. WhatsApp allows you to share text messages, multi-media, location & now money. With all these useful features, you may want to schedule a WhatsApp message for wishing someone their birthday or remind your friends about some events. Or if you're a business, you may want to schedule payment reminders on the last day of subscriptions or cart reminders to your customers' WhatsApp. Or, your business needs to automate WhatsApp Business greeting messages to all new customers/subscribers.",
    ],
    [
        'slug' => 'bulk-message',
        'title' => 'Bulk message',
        'featured' => false,
        'status' => true,
        'preview_image' => 'uploads/23/03/167817697016QUKcDn2rlERcMDuR2p.png',
        'banner_image' => 'assets/frontend/img/features/feature2.jpeg',
        'excerpt' => 'WA Bulk messaging is the dissemination of large numbers of messages for delivery to WASender software. It is used by media companies, banks and other enterprises and consumer brands for a variety of purposes including entertainment, enterprise and mobile marketing.',
        'main_description' => "A bulk message is a message that is sent from a single WhatsApp Business user to multiple phone numbers at the same time. All receivers of the message will see it coming in as a private message. WhatsApp bulk messaging first was a consumer-only feature, but it's now also available for businesses. For businesses, this means they can now also use WhatsApp for outbound marketing activities.",
    ],
    [
        'slug' => 'reset-api-for-app',
        'title' => 'RESET API for App',
        'featured' => false,
        'status' => true,
        'preview_image' => 'uploads/23/03/1678177358eT0wu71Go2ANWmiEVTrP.png',
        'banner_image' => 'assets/frontend/img/features/feature1.jpeg',
        'excerpt' => 'Representational state transfer is a software architectural style that describes the architecture of the Web.',
        'main_description' => "An API is a set of definitions and protocols for building and integrating application software. It's sometimes referred to as a contract between an information provider and an information user - establishing the content required from the consumer (the call) and the content required by the producer (the response). For example, the API design for a weather service could specify that the user supply a zip code and that the producer reply with a 2-part answer, the first being the high temperature, and the second being the low.",
    ],
];
