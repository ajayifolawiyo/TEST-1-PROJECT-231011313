import express from "express";
import path from "path";
import { createServer as createViteServer } from "vite";
import dotenv from "dotenv";
import { GoogleGenAI } from "@google/genai";

dotenv.config();

async function startServer() {
  const app = express();
  const PORT = 3000;

  app.use(express.json());

  // Initialize Gemini safely
  let ai: GoogleGenAI | null = null;
  try {
    const apiKey = process.env.GEMINI_API_KEY;
    if (apiKey) {
      ai = new GoogleGenAI({
        apiKey,
        httpOptions: {
          headers: {
            'User-Agent': 'aistudio-build',
          }
        }
      });
    } else {
      console.warn("GEMINI_API_KEY is not defined in the environment.");
    }
  } catch (error) {
    console.error("Error initializing GoogleGenAI:", error);
  }

  // 1. API: Chat and advisory proxy
  app.post("/api/chat", async (req, res) => {
    try {
      const { message, history } = req.body;
      if (!message) {
        return res.status(400).json({ error: "Message is required." });
      }

      if (!ai) {
        return res.status(530).json({ 
          error: "Gemini AI service is currently unavailable. Please verify that the GEMINI_API_KEY is configured in the Secrets panel." 
        });
      }

      const systemInstruction = `You are the lead Trade Finance Advisor at Global Bridge SBLC Advisory (GBA).
Your expertise is in Standby Letters of Credit (SBLC - SWIFT MT760), Bank Guarantees (BG), and structured trade credit instruments under ICC rules (UCP 600, URDG 758, ISP98).
Answer user questions with high fidelity, precision, and financial correctness.
Be transparent about fees, regulatory compliance, eligibility criteria, and procedures.
If asked about rates: standard advisory/structuring fee is 0.85% to 1.5% of face value depending on complexity, plus issuing bank transmission tariffs.
Explain that GBA is an advisory and structuring firm, NOT a direct clearing bank; SBLCs are structured by GBA and issued via major SWIFT-capable financial institutions (e.g., Barclays, HSBC, Lloyds) to ensure absolute acceptability.
Keep responses concise, professional, clear, and structured (use bullet points or numbered lists where appropriate). Do not use fake or exaggerated claims. Provide actual, accurate trade finance principles.`;

      // Build context from history
      let contents = "";
      if (history && Array.isArray(history)) {
        history.forEach((h: { role: string; text: string }) => {
          contents += `${h.role === 'user' ? 'User' : 'Advisor'}: ${h.text}\n`;
        });
      }
      contents += `User: ${message}\nAdvisor:`;

      const response = await ai.models.generateContent({
        model: "gemini-3.5-flash",
        contents,
        config: {
          systemInstruction,
          temperature: 0.7,
        }
      });

      res.json({ text: response.text });
    } catch (error: any) {
      console.error("Error in /api/chat:", error);
      res.status(500).json({ error: error?.message || "Internal server error" });
    }
  });

  // 2. API: Generate standard MT760 SBLC draft
  app.post("/api/generate-draft", async (req, res) => {
    try {
      const { applicant, beneficiary, amount, currency, expiryDate, issuingBank, purpose, rules } = req.body;
      
      if (!applicant || !beneficiary || !amount || !currency) {
        return res.status(400).json({ error: "Missing required parameters for SBLC drafting." });
      }

      if (!ai) {
        // Return a realistic mock draft if Gemini is not available
        return res.json({
          isMock: true,
          draft: `{1:F01GBASBLCLONXXXX0000000000}
{2:I760BENEFICIARYXXXXN}
{4:
:20:TRANSACTION REFERENCE
    GBA-SBLC-${Math.floor(100000 + Math.random() * 900000)}
:30:DATE OF EFFECT
    ${new Date().toISOString().split('T')[0]}
:40C:APPLICABLE RULES
    ${rules || 'URDG758'}
:77C:DETAILS OF GUARANTEE
    WE HEREBY ESTABLISH OUR IRREVOCABLE STANDBY LETTER OF CREDIT NO. GBA-MT760
    FOR THE ACCOUNT OF APPLICANT:
    ${applicant.toUpperCase()}
    IN FAVOR OF BENEFICIARY:
    ${beneficiary.toUpperCase()}
    FOR AN AMOUNT NOT EXCEEDING ${currency} ${Number(amount).toLocaleString()}
    EXPIRING ON ${expiryDate || '2026-12-31'} AT OUR COUNTERS.
    
    DEMAND FOR PAYMENT UNDER THIS INSTRUMENT MUST BE ACCOMPANIED BY A
    SIGNED STATEMENT BY THE BENEFICIARY CERTIFYING THAT APPLICANT IS IN
    BREACH OF THEIR UNDERLYING OBLIGATIONS RELATING TO:
    "${purpose.toUpperCase()}"
    AND THAT SUCH BREACH REMAINS UNREMEDIED.
-}`
        });
      }

      const prompt = `Generate a standard SWIFT MT760 SBLC (Standby Letter of Credit) Draft Spec with realistic banking clauses based on the following details:
- Applicant Name: ${applicant}
- Beneficiary Name: ${beneficiary}
- Amount: ${currency} ${amount}
- Expiry Date: ${expiryDate}
- Issuing Bank preference: ${issuingBank || 'Top Tier European Clearing Bank'}
- Trade Purpose/Contract: ${purpose}
- Governing Rules: ${rules || 'URDG 758'}

Format the output strictly as a highly professional, well-structured, monospaced SWIFT block code (using standard SWIFT tags like :20:, :30:, :40C:, :77C:) and add a clean, brief advisory note at the end explaining the formal banking procedures for SWIFT transmission. Keep it extremely clean.`;

      const response = await ai.models.generateContent({
        model: "gemini-3.5-flash",
        contents: prompt,
        config: {
          systemInstruction: "You are an expert SWIFT standards specialist and international Trade Finance compliance officer.",
          temperature: 0.2,
        }
      });

      res.json({ draft: response.text });
    } catch (error: any) {
      console.error("Error in /api/generate-draft:", error);
      res.status(500).json({ error: error?.message || "Internal server error" });
    }
  });

  // 3. Vite middleware for asset serving
  if (process.env.NODE_ENV !== "production") {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: "spa",
    });
    app.use(vite.middlewares);
  } else {
    const distPath = path.join(process.cwd(), 'dist');
    app.use(express.static(distPath));
    app.get('*', (req, res) => {
      res.sendFile(path.join(distPath, 'index.html'));
    });
  }

  app.listen(PORT, "0.0.0.0", () => {
    console.log(`Server running on http://localhost:${PORT}`);
  });
}

startServer().catch((err) => {
  console.error("Failed to start server:", err);
});
