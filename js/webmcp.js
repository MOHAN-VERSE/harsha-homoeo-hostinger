(() => {
    "use strict";

    const mc = document.modelContext || navigator.modelContext;

    if (!mc) {
        console.info("WebMCP is not available in this browser.");
        return;
    }

    const clinic = {
        name: "Harsha Homoeo Clinic",
        doctor: "Dr. Harshavarthini",
        qualifications: "B.H.M.S., M.D. (Homoeopathy), M.Sc. (Psychology), DNHE",
        phone: "+91 7598201874",
        email: "harshahomoeoclinic@gmail.com",
        website: "https://harshahomoeo.com",
        address: "7th Street, opposite lane to HDFC Bank, Bharathi Nagar, Ramanathapuram, Tamil Nadu 623504",
        generalHours: "Monday to Saturday, 9:30 AM to 8:30 PM",
        tokenHours: "Monday to Saturday, 9:30 AM to 1:30 PM and 4:00 PM to 7:30 PM",
        sunday: "Prior appointment only"
    };

    const emptySchema = {
        type: "object",
        properties: {}
    };

    const tools = [
        {
            name: "get_clinic_details",
            description: "Get the public identity and doctor details of Harsha Homoeo Clinic.",
            inputSchema: emptySchema,
            execute: () => clinic
        },
        {
            name: "get_clinic_hours",
            description: "Get general opening hours and token consultation hours.",
            inputSchema: emptySchema,
            execute: () => ({
                general_hours: clinic.generalHours,
                token_hours: clinic.tokenHours,
                sunday: clinic.sunday,
                note: "Consultations outside token hours are by prior appointment."
            })
        },
        {
            name: "get_contact_information",
            description: "Get the clinic's public address, phone, email and website.",
            inputSchema: emptySchema,
            execute: () => ({
                address: clinic.address,
                phone: clinic.phone,
                email: clinic.email,
                website: clinic.website,
                whatsapp: "https://wa.me/917598201874"
            })
        },
        {
            name: "get_services",
            description: "Retrieve the services displayed in the clinic website's treatments section.",
            inputSchema: emptySchema,
            execute: () => {
                const section = document.querySelector("#treatments");

                return section
                    ? { services: section.innerText.trim() }
                    : { message: "Services section is currently unavailable." };
            }
        },
        {
            name: "get_gallery",
            description: "Retrieve publicly displayed clinic gallery images.",
            inputSchema: emptySchema,
            execute: () => {
                const gallery = document.querySelector("#clinicGallery");

                if (!gallery) {
                    return { images: [], message: "Gallery unavailable." };
                }

                return {
                    images: Array.from(gallery.querySelectorAll("img"))
                        .filter(img => img.src)
                        .map(img => ({
                            title: img.alt || "Clinic gallery image",
                            image_url: img.src
                        }))
                };
            }
        },
        {
            name: "get_appointment_information",
            description: "Explain how visitors can request an appointment.",
            inputSchema: emptySchema,
            execute: () => ({
                method: "WhatsApp",
                phone: clinic.phone,
                whatsapp: "https://wa.me/917598201874",
                note: "Sending an appointment request does not guarantee confirmation."
            })
        }
    ];

    async function registerTools() {
        for (const tool of tools) {
            try {
                await mc.registerTool(tool);
                console.info("WebMCP registered:", tool.name);
            } catch (error) {
                console.error("WebMCP registration failed:", tool.name, error);
            }
        }

        console.info("Harsha Homoeo Clinic WebMCP registration completed.");
    }

    registerTools();

})();