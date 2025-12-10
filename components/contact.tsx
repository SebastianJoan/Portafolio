"use client"

import { useEffect, useRef, useState } from "react"
import { Mail, Send, MessageCircle } from "lucide-react"
import { Button } from "@/components/ui/button"

export default function Contact() {
  const [isVisible, setIsVisible] = useState(false)
  const sectionRef = useRef<HTMLElement>(null)

  useEffect(() => {
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsVisible(true)
        }
      },
      { threshold: 0.1 },
    )

    if (sectionRef.current) {
      observer.observe(sectionRef.current)
    }

    return () => observer.disconnect()
  }, [])

  return (
    <section id="contact" ref={sectionRef} className="py-24 bg-gradient-to-b from-background to-card/30">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-3xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Contacto
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="glass p-8 md:p-12 rounded-lg text-center">
            <Mail className="w-16 h-16 text-primary mx-auto mb-6" />

            <h3 className="text-2xl md:text-3xl font-bold mb-4">¿Tienes un proyecto en mente?</h3>

            <p className="text-lg text-muted-foreground mb-8 text-balance leading-relaxed">
              Estoy disponible para oportunidades laborales, colaboraciones en proyectos interesantes o simplemente para
              conversar sobre tecnología y sistemas.
            </p>

            <div className="space-y-4 mb-8">
              <a
                href="mailto:cto@overwatch.com.co"
                className="block text-xl font-mono text-primary hover:text-accent transition-colors font-semibold"
              >
                cto@overwatch.com.co
              </a>
              <div className="flex flex-col sm:flex-row gap-2 justify-center text-sm text-muted-foreground">
                <a href="mailto:sebastiangiraldo3@gmail.com" className="hover:text-primary transition-colors">
                  sebastiangiraldo3@gmail.com
                </a>
                <span className="hidden sm:inline">|</span>
                <a href="mailto:sebastiangiraldo3@outlook.com" className="hover:text-primary transition-colors">
                  sebastiangiraldo3@outlook.com
                </a>
              </div>
            </div>

            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              <Button
                size="lg"
                className="bg-primary text-primary-foreground hover:bg-primary/90 font-semibold group"
                asChild
              >
                <a href="mailto:cto@overwatch.com.co">
                  <Send className="w-5 h-5 mr-2 group-hover:translate-x-1 transition-transform" />
                  Enviar Email
                </a>
              </Button>

              <Button
                size="lg"
                variant="outline"
                className="border-[#25D366] text-[#25D366] hover:bg-[#25D366] hover:text-white font-semibold group bg-transparent"
                asChild
              >
                <a href="https://wa.me/573000000000" target="_blank" rel="noopener noreferrer">
                  <MessageCircle className="w-5 h-5 mr-2 group-hover:scale-110 transition-transform" />
                  WhatsApp
                </a>
              </Button>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
