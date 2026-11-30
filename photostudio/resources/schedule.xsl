<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
<xsl:output method="html" encoding="UTF-8"/>
<xsl:template match="/schedule"><table class="table"><thead><tr><th>Секция</th><th>День</th><th>Время</th><th>Зал</th></tr></thead><tbody><xsl:apply-templates select="lesson"/></tbody></table></xsl:template>
<xsl:template match="lesson"><tr><td><xsl:value-of select="section"/></td><td><xsl:value-of select="day"/></td><td><xsl:value-of select="substring(time,1,5)"/></td><td><xsl:value-of select="hall"/></td></tr></xsl:template>
</xsl:stylesheet>
