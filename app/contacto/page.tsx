"use client"

import { useState } from "react"
import { ArrowRight, Mail, MapPin, Phone, Instagram } from "lucide-react"
import Image from "next/image"

import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Textarea } from "@/components/ui/textarea"
import { toast } from "@/hooks/use-toast"

export default function ContactoPage() {
  const [formData, setFormData] = useState({
    nombre: "",
    email: "",
    telefono: "",
    asunto: "",
    mensaje: "",
    tipoContacto: "consulta",
    preferencia: "",
  })

  const handleChange = (e) => {
    const { name, value } = e.target
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSelectChange = (name, value) => {
    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const handleSubmit = (e) => {
    e.preventDefault()
    console.log("Formulario enviado:", formData)
    toast({
      title: "Formulario enviado",
      description: "Nos pondremos en contacto contigo pronto.",
    })
    // Aquí iría la lógica para enviar el formulario a un servidor
    setFormData({
      nombre: "",
      email: "",
      telefono: "",
      asunto: "",
      mensaje: "",
      tipoContacto: "consulta",
      preferencia: "",
    })
  }

  return (
    <main className="flex-1">
      <section className="bg-[#b0cccb]/30 py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="flex flex-col items-center justify-center space-y-4 text-center">
            <div className="space-y-2">
              <h1 className="text-3xl font-bold tracking-tighter text-[#606c38] sm:text-4xl md:text-5xl">Contacto</h1>
              <p className="max-w-[900px] text-gray-700 md:text-xl">
                Estamos aquí para ayudarte. Ponte en contacto con nosotros para cualquier consulta, reserva o
                información adicional.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section className="py-12 md:py-20">
        <div className="container px-4 md:px-6">
          <div className="grid gap-10 lg:grid-cols-2 lg:gap-16">
            {/* Formulario de contacto */}
            <div className="rounded-lg border border-[#b0cccb] bg-white p-6 shadow-sm">
              <div className="mb-6">
                <h2 className="text-2xl font-bold tracking-tighter text-[#606c38]">Envíanos un Mensaje</h2>
                <p className="mt-2 text-gray-700">
                  Completa el formulario y nos pondremos en contacto contigo lo antes posible.
                </p>
              </div>
              <form onSubmit={handleSubmit} className="space-y-4">
                <div className="grid gap-4 sm:grid-cols-2">
                  <div className="space-y-2">
                    <Label htmlFor="nombre">Nombre Completo</Label>
                    <Input
                      id="nombre"
                      name="nombre"
                      value={formData.nombre}
                      onChange={handleChange}
                      placeholder="Tu nombre"
                      required
                      className="border-[#b0cccb] focus-visible:ring-[#606c38]"
                    />
                  </div>
                  <div className="space-y-2">
                    <Label htmlFor="email">Correo Electrónico</Label>
                    <Input
                      id="email"
                      name="email"
                      type="email"
                      value={formData.email}
                      onChange={handleChange}
                      placeholder="tu@email.com"
                      required
                      className="border-[#b0cccb] focus-visible:ring-[#606c38]"
                    />
                  </div>
                </div>
                <div className="grid gap-4 sm:grid-cols-2">
                  <div className="space-y-2">
                    <Label htmlFor="telefono">Teléfono</Label>
                    <Input
                      id="telefono"
                      name="telefono"
                      type="tel"
                      value={formData.telefono}
                      onChange={handleChange}
                      placeholder="Tu número de teléfono"
                      className="border-[#b0cccb] focus-visible:ring-[#606c38]"
                    />
                  </div>
                  <div className="space-y-2">
                    <Label htmlFor="asunto">Asunto</Label>
                    <Input
                      id="asunto"
                      name="asunto"
                      value={formData.asunto}
                      onChange={handleChange}
                      placeholder="Asunto de tu mensaje"
                      required
                      className="border-[#b0cccb] focus-visible:ring-[#606c38]"
                    />
                  </div>
                </div>
                <div className="space-y-2">
                  <Label>Tipo de Contacto</Label>
                  <RadioGroup
                    value={formData.tipoContacto}
                    onValueChange={(value) => handleSelectChange("tipoContacto", value)}
                    className="flex flex-col space-y-1 sm:flex-row sm:space-x-4 sm:space-y-0"
                  >
                    <div className="flex items-center space-x-2">
                      <RadioGroupItem value="consulta" id="consulta" className="border-[#b0cccb] text-[#606c38]" />
                      <Label htmlFor="consulta" className="font-normal">
                        Consulta General
                      </Label>
                    </div>
                    <div className="flex items-center space-x-2">
                      <RadioGroupItem value="reserva" id="reserva" className="border-[#b0cccb] text-[#606c38]" />
                      <Label htmlFor="reserva" className="font-normal">
                        Reserva de Tratamiento
                      </Label>
                    </div>
                    <div className="flex items-center space-x-2">
                      <RadioGroupItem value="pedido" id="pedido" className="border-[#b0cccb] text-[#606c38]" />
                      <Label htmlFor="pedido" className="font-normal">
                        Información de Pedido
                      </Label>
                    </div>
                  </RadioGroup>
                </div>
                <div className="space-y-2">
                  <Label htmlFor="preferencia">Preferencia de Contacto</Label>
                  <Select
                    value={formData.preferencia}
                    onValueChange={(value) => handleSelectChange("preferencia", value)}
                  >
                    <SelectTrigger className="border-[#b0cccb] focus:ring-[#606c38]">
                      <SelectValue placeholder="Selecciona tu preferencia" />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem value="email">Correo Electrónico</SelectItem>
                      <SelectItem value="telefono">Teléfono</SelectItem>
                      <SelectItem value="whatsapp">WhatsApp</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
                <div className="space-y-2">
                  <Label htmlFor="mensaje">Mensaje</Label>
                  <Textarea
                    id="mensaje"
                    name="mensaje"
                    value={formData.mensaje}
                    onChange={handleChange}
                    placeholder="Escribe tu mensaje aquí..."
                    rows={5}
                    required
                    className="border-[#b0cccb] focus-visible:ring-[#606c38]"
                  />
                </div>
                <Button type="submit" className="w-full bg-[#606c38] hover:bg-[#606c38]/90">
                  Enviar Mensaje
                  <ArrowRight className="ml-2 h-4 w-4" />
                </Button>
              </form>
            </div>

            {/* Información de contacto */}
            <div className="space-y-8">
              <div>
                <h2 className="text-2xl font-bold tracking-tighter text-[#606c38]">Información de Contacto</h2>
                <p className="mt-2 text-gray-700">
                  Puedes contactarnos directamente a través de los siguientes medios o visitar nuestra tienda.
                </p>
              </div>

              <div className="grid gap-6">
                <Card className="border-[#e2ccc6] overflow-hidden">
                  <div className="relative h-48 w-full">
                    <Image src="/images/stand2.png" alt="Tienda QUIESSERE" fill className="object-cover" />
                  </div>
                  <CardContent className="p-6">
                    <div className="flex items-start space-x-4">
                      <MapPin className="h-6 w-6 text-[#606c38]" />
                      <div>
                        <h3 className="font-bold text-[#606c38]">Dirección</h3>
                        <p className="text-sm text-gray-700">Calle Principal 123</p>
                        <p className="text-sm text-gray-700">Ciudad de México, México</p>
                        <p className="mt-2 text-sm text-gray-700">
                          Horario: Lunes a Viernes 10:00 - 19:00, Sábados 10:00 - 14:00
                        </p>
                      </div>
                    </div>
                  </CardContent>
                </Card>

                <div className="grid gap-4 md:grid-cols-2">
                  <Card className="border-[#e2ccc6]">
                    <CardContent className="p-6">
                      <div className="flex items-start space-x-4">
                        <Mail className="h-6 w-6 text-[#606c38]" />
                        <div>
                          <h3 className="font-bold text-[#606c38]">Correo Electrónico</h3>
                          <p className="text-sm text-gray-700">servicio@quiessere.com</p>
                          <p className="mt-1 text-xs text-gray-500">Respondemos en un plazo máximo de 24 horas.</p>
                        </div>
                      </div>
                    </CardContent>
                  </Card>

                  <Card className="border-[#e2ccc6]">
                    <CardContent className="p-6">
                      <div className="flex items-start space-x-4">
                        <Phone className="h-6 w-6 text-[#606c38]" />
                        <div>
                          <h3 className="font-bold text-[#606c38]">Teléfono y WhatsApp</h3>
                          <p className="text-sm text-gray-700">WhatsApp: 3128287624</p>
                          <p className="mt-1 text-xs text-gray-500">Disponible de Lunes a Viernes de 9:00 a 18:00</p>
                        </div>
                      </div>
                    </CardContent>
                  </Card>
                </div>

                <Card className="border-[#e2ccc6]">
                  <CardContent className="p-6">
                    <div className="flex items-start space-x-4">
                      <Instagram className="h-6 w-6 text-[#606c38]" />
                      <div>
                        <h3 className="font-bold text-[#606c38]">Redes Sociales</h3>
                        <p className="text-sm text-gray-700">Instagram: @quiessere</p>
                        <p className="text-sm text-gray-700">Sitio Web: quiessere.infinityfreeapp.com</p>
                        <p className="mt-1 text-xs text-gray-500">
                          Síguenos para conocer nuestras novedades y promociones.
                        </p>
                      </div>
                    </div>
                  </CardContent>
                </Card>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  )
}
