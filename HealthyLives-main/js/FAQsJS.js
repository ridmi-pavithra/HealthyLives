function ShowAns(id) {
	var answer = document.getElementById(id);

	if (answer.style.display === "block") {
		answer.style.display = "none"; //Hide answer
	}
	else {
		answer.style.display = "block"; //Display answer.
	}
}

function Topics(Topic){
	if (Topic == "payments") {
		document.getElementById("topic").innerHTML = "Payments";

		//Payment related questions.
		document.getElementById("Q1").innerHTML = "What happens if I overpay for my appointment?";
		document.getElementById("Q2").innerHTML = "How do I dispute a billing error or incorrect charge on my account?";
		document.getElementById("Q3").innerHTML = "Is there an option for cash payments?";
		document.getElementById("Q4").innerHTML = "Can I pay for my appointment using multiple payment methods?";
		document.getElementById("Q5").innerHTML = "Is my payment information stored on your website?";
		document.getElementById("A1").innerHTML = "If you accidentally overpay for your appointment, the excess amount will be credited to your account for future use or refunded to you upon request. Please contact our billing department for assistance in resolving any overpayment issues.";
		document.getElementById("A2").innerHTML = "If you believe there is a billing error or incorrect charge on your account, please contact our billing department immediately. We will investigate the issue and work to resolve any discrepancies as quickly as possible.";
		document.getElementById("A3").innerHTML = "No, we currently do not accept cash payments through our website system. We offer various online payment methods, including credit/debit cards and other electronic payment options, to make the payment process convenient and secure for our users.";
		document.getElementById("A4").innerHTML = "Yes, we allow split payments using multiple payment methods. Please inform our staff of your preferred payment arrangement when checking in for your appointment.";
		document.getElementById("A5").innerHTML = "We do not store your payment information on our website. All payment transactions are processed securely through our payment gateway partners.";

	}
	else if (Topic == "availability") {
		document.getElementById("topic").innerHTML = "Availability";
		
		//Availability related questions.
		document.getElementById("Q1").innerHTML = "Are doctors available on weekends or holidays?";
		document.getElementById("Q2").innerHTML = "How can I check the availability of a specific doctor?";
		document.getElementById("Q3").innerHTML = "Do you offer evening appointments for those with busy daytime schedules?";
		document.getElementById("Q4").innerHTML = "Are there certain days when specialists are available for consultations?";
		document.getElementById("Q5").innerHTML = "Are there any communication channels where I can reach out for real-time information about doctor availability?";
		document.getElementById("A1").innerHTML = "Yes, some doctors may have availability on weekends and holidays. ";
		document.getElementById("A2").innerHTML = "You can view the availability of each doctor through our online booking system or by contacting our hotline directly.";
		document.getElementById("A3").innerHTML = "Yes, we understand that many individuals have busy daytime schedules. Some doctors may offer evening appointments to accommodate such needs.";
		document.getElementById("A4").innerHTML = "Yes, there are designated days when specialists are available for consultations based on their schedules and availability.You can choose a date and time that works best for you and schedule a consultation with the specialist of your choice.";
		document.getElementById("A5").innerHTML = "Yes, you can contact our customer support team for real-time updates on doctor availability.";
	}
	else if (Topic == 'security') {
		document.getElementById("topic").innerHTML = "Security";
		
		//Security related questions.
		document.getElementById("Q1").innerHTML = "Can I delete my account and personal information?";
		document.getElementById("Q2").innerHTML = "Who has access to my medical records?";
		document.getElementById("Q3").innerHTML = "Do you store my credit card information?";
		document.getElementById("Q4").innerHTML = "Is my information shared with third-party service providers?";
		document.getElementById("Q5").innerHTML = "What should I do if I suspect unauthorized activity on my account?";
		document.getElementById("A1").innerHTML = "Yes, you can request to delete your account and personal information at any time. However, please note that this may affect your access to certain services.";
		document.getElementById("A2").innerHTML = "Only authorized medical personnel have access to your medical records. Your information is kept confidential and is not shared without your consent.";
		document.getElementById("A3").innerHTML = "No, we do not store your credit card information. All payment transactions are processed securely through our payment gateway partners.";
		document.getElementById("A4").innerHTML = "We only share your information with third-party service providers when necessary for providing healthcare services or as required by law. We ensure that these providers adhere to strict security and privacy standards.";
		document.getElementById("A5").innerHTML = "Please contact our customer support immediately if you suspect any unauthorized activity on your account. We will investigate and take appropriate action.";
	}
	else if (Topic == 'appointment') {
		document.getElementById("topic").innerHTML = "Appointment";
		
		//Appointment related questions.
		document.getElementById("Q1").innerHTML = "Can I reschedule or cancel my appointment?";
		document.getElementById("Q2").innerHTML = "Is there a waiting list for appointments?";
		document.getElementById("Q3").innerHTML = "Can I book appointments for family members?";
		document.getElementById("Q4").innerHTML = "Can I request a specific doctor for my appointment?";
		document.getElementById("Q5").innerHTML = "Do you offer home visits or mobile healthcare services?";
		document.getElementById("A1").innerHTML = "Yes, you can easily reschedule or cancel your appointment by logging into your account and accessing the appointment section.";
		document.getElementById("A2").innerHTML = "Yes, we have a waiting list option available. If your preferred time slot is not available, you can choose to be placed on the waiting list.";
		document.getElementById("A3").innerHTML = "Yes, you can book appointments for family members after adding them to your account.";
		document.getElementById("A4").innerHTML = "Yes, you can specify your preferred doctor during the appointment booking process, subject to their availability.";
		document.getElementById("A5").innerHTML = "At this time, we do not offer home visits or mobile healthcare services. However, ";
	}
}