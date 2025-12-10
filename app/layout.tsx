import type React from "react"
import type { Metadata } from "next"
import { Inter, JetBrains_Mono } from "next/font/google" 
import "./globals.css"

const inter = Inter({
  subsets: ["latin"],
  variable: "--font-inter",
  display: "swap",
})

const jetbrainsMono = JetBrains_Mono({
  subsets: ["latin"],
  variable: "--font-jetbrains-mono",
  display: "swap",
})

export const metadata: Metadata = {
  title: "Joan Sebastian Giraldo Morales | Full Stack Developer & CTO",
  description:
    "Ingeniero de Sistemas especializado en desarrollo full stack, arquitectura de sistemas y ciberseguridad. +4 años de experiencia construyendo sistemas CMMS en producción con Laravel, React, Node.js y Flutter.",
  keywords: [
    "Full Stack Developer",
    "Ingeniero de Sistemas",
    "CTO",
    "Laravel",
    "React",
    "Next.js",
    "PHP",
    "Node.js",
    "Flutter",
    "Ciberseguridad",
    "CMMS",
    "Barrancabermeja",
    "Colombia",
  ],
  authors: [{ name: "Joan Sebastian Giraldo Morales" }],
  creator: "Joan Sebastian Giraldo Morales",
  publisher: "Joan Sebastian Giraldo Morales",
  metadataBase: new URL("https://sgiraldomor.com"),
  alternates: {
    canonical: "/",
  },
  openGraph: {
    type: "website",
    locale: "es_CO",
    url: "https://sgiraldomor.com",
    title: "Joan Sebastian Giraldo Morales | Full Stack Developer & CTO",
    description:
      "Ingeniero de Sistemas especializado en desarrollo full stack, arquitectura de sistemas y ciberseguridad. Construyendo soluciones robustas que impulsan negocios reales.",
    siteName: "Joan Sebastian Giraldo Morales Portfolio",
    images: [
      {
        url: "/og-image.jpg",
        width: 1200,
        height: 630,
        alt: "Joan Sebastian Giraldo Morales - Full Stack Developer",
      },
    ],
  },
  twitter: {
    card: "summary_large_image",
    title: "Joan Sebastian Giraldo Morales | Full Stack Developer & CTO",
    description: "Ingeniero de Sistemas especializado en desarrollo full stack y arquitectura de sistemas",
    images: ["/og-image.jpg"],
  },
  robots: {
    index: true,
    follow: true,
    googleBot: {
      index: true,
      follow: true,
      "max-video-preview": -1,
      "max-image-preview": "large",
      "max-snippet": -1,
    },
  },
  icons: {
    icon: [
      {
        url: "/icon-light-32x32.png",
        media: "(prefers-color-scheme: light)",
      },
      {
        url: "/icon-dark-32x32.png",
        media: "(prefers-color-scheme: dark)",
      },
      {
        url: "/icon.svg",
        type: "image/svg+xml",
      },
    ],
    apple: "/apple-icon.png",
  },
}

const jsonLd = {
  "@context": "https://schema.org",
  "@type": "Person",
  name: "Joan Sebastian Giraldo Morales",
  jobTitle: "Full Stack Developer & CTO",
  url: "https://sgiraldomor.com",
  sameAs: ["https://github.com/sgiraldomor", "https://linkedin.com/in/sgiraldomor"],
  email: "sebastiangiraldo3@gmail.com",
  alumniOf: {
    "@type": "EducationalOrganization",
    name: "Universidad de Investigación y Desarrollo (UDI)",
  },
  knowsAbout: [
    "Full Stack Development",
    "Laravel",
    "React",
    "Next.js",
    "Node.js",
    "PHP",
    "Flutter",
    "MySQL",
    "Ciberseguridad",
    "Arquitectura de Software",
  ],
  worksFor: {
    "@type": "Organization",
    name: "GSI GROUP S.A.S",
  },
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode
}>) {
  return (
    <html lang="es" className="dark">
      <head>
        <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }} />
      </head>
      <body className={`${inter.className} font-sans antialiased`}>
        {children} 
      </body>
    </html>
  )
}
